<?php

/**
 * @package     Cybersalt.Module
 * @subpackage  mod_currentcat_children_and_articles
 *
 * @copyright   (C) 2025-2026 Cybersalt Consulting Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Helper\TagsHelper;
use Joomla\CMS\Language\Multilanguage;

$app   = Factory::getApplication();
$input = $app->getInput();

$option = $input->getCmd('option');
$view   = $input->getCmd('view');

$article              = null;
$childCategories      = [];
$currentCategoryTitle = '';
$articles             = [];
$siblingArticles      = [];

if ($option !== 'com_content' || !in_array($view, ['category', 'article'], true)) {
    return;
}

// Guarded, so a second copy of the module on the same page doesn't redeclare this function.
if (!function_exists('modCurrentCat_collectChildren')) {
    /**
     * Collect subcategories down to a depth. 1 means direct children only; 0 means unlimited.
     *
     * @param   object  $node     The category to start from
     * @param   int     $depth    Levels still to collect, 0 for unlimited
     * @param   int[]   $exclude  Category ids to skip, with everything below them
     * @param   array   $out      The collected categories
     * @param   int     $limit    The most categories to collect, 0 for no limit
     *
     * @return  void
     */
    function modCurrentCat_collectChildren($node, int $depth, array $exclude, array &$out, int $limit = 0): void
    {
        foreach ($node->getChildren() as $child) {
            if (in_array((int) $child->id, $exclude, true)) {
                continue;
            }

            $out[] = $child;

            if ($depth !== 1 && ($limit === 0 || count($out) < $limit)) {
                modCurrentCat_collectChildren($child, max(0, $depth - 1), $exclude, $out, $limit);
            }

            if ($limit > 0 && count($out) >= $limit) {
                return;
            }
        }
    }
}

$showCatView   = (int) $params->get('show_on_category_view', 1);
$showArtView   = (int) $params->get('show_on_article_view', 1);
$showSubSec    = (int) $params->get('show_section_subcategories', 1);
$showCatArtSec = (int) $params->get('show_section_category_articles', 1);
$showSibSec    = (int) $params->get('show_section_siblings', 1);

$orderCat = (string) $params->get('order_by_category', 'publish_up');
$dirCat   = (string) $params->get('order_dir_category', 'DESC');
$orderSib = (string) $params->get('order_by_siblings', 'publish_up');
$dirSib   = (string) $params->get('order_dir_siblings', 'DESC');

$featCat = (string) $params->get('featured_filter_category', 'include'); // include|only|hide
$featSib = (string) $params->get('featured_filter_siblings', 'include'); // include|only|hide

$siblingsMode = (string) $params->get('siblings_mode', 'category'); // category|tags

// The field is a multi-select (array); a comma-separated string is still accepted.
$excludeParam = $params->get('exclude_category_ids', []);
$exclude      = array_values(array_filter(array_map('intval', is_array($excludeParam)
    ? $excludeParam
    : preg_split('/\s*,\s*/', (string) $excludeParam, -1, PREG_SPLIT_NO_EMPTY))));

$component  = $app->bootComponent('com_content');
$factory    = $component->getMVCFactory();
$categories = $component->getCategory();

/**
 * An Articles model with the module's ordering, direction, featured filter and limit applied.
 * The Category model is not used for lists: it replaces list.ordering with the menu item's
 * ordering, so the module's own ordering options had no effect.
 */
$createListModel = function (string $orderBy, string $direction, string $featured, int $limit) use ($app, $factory) {
    $orderColumns = ['publish_up', 'created', 'modified', 'title', 'hits', 'ordering'];
    $featuredMap  = ['include' => 'show', 'only' => 'only', 'hide' => 'hide'];

    /** @var \Joomla\Component\Content\Site\Model\ArticlesModel $model */
    $model = $factory->createModel('Articles', 'Site', ['ignore_request' => true]);
    $model->setState('params', $app->getParams());
    $model->setState('load_tags', false);
    $model->setState('filter.published', 1);
    $model->setState('filter.access', true);
    $model->setState('filter.language', Multilanguage::isEnabled());
    $model->setState('filter.featured', $featuredMap[$featured] ?? 'show');
    $model->setState('list.ordering', 'a.' . (in_array($orderBy, $orderColumns, true) ? $orderBy : 'publish_up'));
    $model->setState('list.direction', strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC');
    $model->setState('list.start', 0);
    $model->setState('list.limit', max(0, $limit));

    return $model;
};

if ($view === 'category' && $showCatView) {
    $catId = $input->getInt('id');
    $node  = $catId ? $categories->get($catId) : null;

    if ($node) {
        $currentCategoryTitle = (string) $node->title;

        if ($showSubSec) {
            modCurrentCat_collectChildren(
                $node,
                max(0, (int) $params->get('child_depth', 1)),
                $exclude,
                $childCategories,
                max(0, (int) $params->get('subcats_limit', 0))
            );
        }

        if ($showCatArtSec) {
            $model = $createListModel($orderCat, $dirCat, $featCat, (int) $params->get('limit', 10));
            $model->setState('filter.category_id', (int) $node->id);

            $articles = $model->getItems() ?: [];
        }
    }
} elseif ($view === 'article' && $showArtView && $showSibSec && (int) $params->get('show_siblings', 1)) { // show_siblings: legacy param
    $articleId = $input->getInt('id');

    if ($articleId) {
        /** @var \Joomla\Component\Content\Site\Model\ArticleModel $articleModel */
        $articleModel = $factory->createModel('Article', 'Site', ['ignore_request' => true]);
        $articleModel->setState('params', $app->getParams());
        $articleModel->setState('filter.published', 1);
        $articleModel->setState('filter.archived', 2);
        $articleModel->setState('filter.language', Multilanguage::isEnabled());
        // Left unset on purpose: with filter.access on, the model marks every article as viewable.
        $articleModel->setState('filter.access', false);
        $articleModel->setState('article.id', $articleId);

        try {
            $article = $articleModel->getItem() ?: null;
        } catch (\Throwable $e) {
            $article = null;
        }

        // Nothing to relate to when the visitor can't read the article itself.
        if ($article && !$article->params->get('access-view')) {
            $article = null;
        }
    }

    if ($article) {
        if ($siblingsMode === 'tags') {
            // Only published tags the visitor may see.
            $tagIds = array_map('intval', array_column((new TagsHelper())->getItemTags('com_content.article', $articleId), 'tag_id'));

            if ($tagIds) {
                // Articles sharing any of the current article's tags, from any category
                $listModel = $createListModel($orderSib, $dirSib, $featSib, (int) $params->get('siblings_limit', 10));
                $listModel->setState('filter.tag', $tagIds);
                $listModel->setState('filter.article_id', $articleId);
                $listModel->setState('filter.article_id.include', false);

                if ($exclude) {
                    $listModel->setState('filter.category_id', $exclude);
                    $listModel->setState('filter.category_id.include', false);
                }

                $siblingArticles = $listModel->getItems() ?: [];
            } else {
                $siblingsMode = 'category';
            }
        }

        if ($siblingsMode === 'category' && !empty($article->catid)) {
            $node                 = $categories->get((int) $article->catid);
            $currentCategoryTitle = $node ? (string) $node->title : '';

            $catModel = $createListModel($orderSib, $dirSib, $featSib, (int) $params->get('siblings_limit', 10));
            $catModel->setState('filter.category_id', (int) $article->catid);
            $catModel->setState('filter.article_id', $articleId);
            $catModel->setState('filter.article_id.include', false);

            $siblingArticles = $catModel->getItems() ?: [];
        }
    }
}

// No output at all when there's nothing to list, so Joomla hides the module and its title.
if (!$childCategories && !$articles && !$siblingArticles) {
    return;
}

require ModuleHelper::getLayoutPath('mod_currentcat_children_and_articles', $params->get('layout', 'default'));
