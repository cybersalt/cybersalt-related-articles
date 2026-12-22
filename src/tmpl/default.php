<?php

/**
 * @package     Cybersalt.Module
 * @subpackage  mod_currentcat_children_and_articles
 *
 * @copyright   (C) 2025-2026 Cybersalt Consulting Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\Component\Content\Site\Helper\RouteHelper;

$showHeadings = (int) $params->get('show_subheading', 1);

// The manifest saves these as show_/link_catname_after_heading; the long names were never saved by the form.
$showCategoryNameAfter = (int) $params->get('show_catname_after_heading', $params->get('show_category_name_after_heading', 0));
$linkCategoryNameAfter = (int) $params->get('link_catname_after_heading', $params->get('link_category_name_after_heading', 0));

// Empty in "Shared tags" mode, where the articles come from any category.
$categoryName = '';

if ($showCategoryNameAfter && $currentCategoryTitle !== '') {
    $categoryName = htmlspecialchars($currentCategoryTitle, ENT_QUOTES, 'UTF-8');

    if ($linkCategoryNameAfter) {
        // On an article page the request id is the article's, so take the category from the article.
        $linkId       = $article ? (int) $article->catid : $input->getInt('id');
        $categoryName = '<a href="' . Route::_(RouteHelper::getCategoryRoute($linkId, $article->language ?? 0)) . '">' . $categoryName . '</a>';
    }
}

// Your own heading text, or the default one.
$heading = static fn (string $param, string $default): string => trim((string) $params->get($param, '')) ?: Text::_($default);

$style = (string) $params->get('output_style', 'stack'); // stack|grid2|grid3

// Escape "</" so no value can close the <style> block; "<" and ">" on their own are valid CSS.
$cssValue  = static fn (string $param): string => str_replace('</', '<\/', trim((string) $params->get($param, '')));
$customCss = $cssValue('css_custom');

$rootId = 'mod-currentcat-' . (int) ($module->id ?? 0);
$css    = '';

if ((int) $params->get('css_enable', 1)) {
    $colour = static fn (string $param, string $rule = 'color: %s;', string $default = ''): string
        => ($value = $cssValue($param) ?: $default) !== '' ? sprintf($rule, $value) : '';

    // Up to 2 or 3 columns: a column is never narrower than 11rem, so a narrow position gets fewer.
    $columns = static fn (int $number): string => 'grid-template-columns: repeat(auto-fill, minmax(min(100%, max(11rem, (100% - '
        . ($number - 1) . ' * .5rem) / ' . $number . ')), 1fr));';

    $css = "#$rootId { " . $colour('css_text_color') . " }\n"
        . "#$rootId .mod-currentcat__heading { " . $colour('css_heading_color') . " margin: 0 0 .5rem; font-weight: 600; }\n"
        . "#$rootId a { " . $colour('css_link_color') . " text-decoration: none; }\n"
        . "#$rootId a:hover, #$rootId a:focus-visible { " . $colour('css_link_hover_color') . " text-decoration: underline; }\n"
        . "#$rootId .mod-currentcat__list { display: grid; gap: .5rem; }\n"
        . "#$rootId .mod-currentcat__list + .mod-currentcat__heading { margin-top: 1.5rem; }\n"
        . "#$rootId.mod-currentcat--stack .mod-currentcat__item { padding: .35rem 0; "
        . $colour('css_divider_color', 'border-bottom: 1px solid %s;', 'rgba(128, 128, 128, .3)') . " }\n"
        . "#$rootId.mod-currentcat--stack .mod-currentcat__item:last-child { border-bottom: 0; }\n"
        . "#$rootId.mod-currentcat--grid2 .mod-currentcat__list { " . $columns(2) . " }\n"
        . "#$rootId.mod-currentcat--grid3 .mod-currentcat__list { " . $columns(3) . " }\n";
}

// Through the asset manager, so Joomla can add its nonce on sites with a Content Security Policy.
if ($css . $customCss !== '') {
    $app->getDocument()->getWebAssetManager()->addInlineStyle($css . $customCss);
}
?>
<div id="<?php echo $rootId; ?>" class="mod-currentcat mod-currentcat--<?php echo htmlspecialchars($style, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if ($childCategories) : ?>
        <?php if ($showHeadings) : ?>
            <h3 class="mod-currentcat__heading"><?php echo htmlspecialchars($heading('text_subcategories', 'MOD_CURRENTCAT_SUBCATEGORIES'), ENT_QUOTES, 'UTF-8'); ?></h3>
            <?php if ($categoryName !== '') : ?>
                <div class="mod-currentcat__catname"><?php echo $categoryName; ?></div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="mod-currentcat__list mod-currentcat__subcategories">
            <?php foreach ($childCategories as $child) : ?>
                <div class="mod-currentcat__item mod-currentcat__subcategory">
                    <a class="mod-currentcat__link" href="<?php echo Route::_(RouteHelper::getCategoryRoute($child->id, $child->language)); ?>">
                        <?php echo htmlspecialchars($child->title, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($articles) : ?>
        <?php if ($showHeadings) : ?>
            <h3 class="mod-currentcat__heading"><?php echo htmlspecialchars($heading('text_articles', 'MOD_CURRENTCAT_ARTICLES_IN_CATEGORY'), ENT_QUOTES, 'UTF-8'); ?></h3>
            <?php if ($categoryName !== '') : ?>
                <div class="mod-currentcat__catname"><?php echo $categoryName; ?></div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="mod-currentcat__list mod-currentcat__articles">
            <?php foreach ($articles as $item) : ?>
                <div class="mod-currentcat__item mod-currentcat__article">
                    <a class="mod-currentcat__link" href="<?php echo Route::_(RouteHelper::getArticleRoute($item->id . ':' . $item->alias, $item->catid, $item->language)); ?>">
                        <?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($siblingArticles) : ?>
        <?php if ($showHeadings) : ?>
            <h3 class="mod-currentcat__heading"><?php echo htmlspecialchars($heading('text_siblings', $siblingsMode === 'tags' ? 'MOD_CURRENTCAT_RELATED_ARTICLES' : 'MOD_CURRENTCAT_MORE_FROM_CATEGORY'), ENT_QUOTES, 'UTF-8'); ?></h3>
            <?php if ($categoryName !== '') : ?>
                <div class="mod-currentcat__catname"><?php echo $categoryName; ?></div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="mod-currentcat__list mod-currentcat__siblings">
            <?php foreach ($siblingArticles as $item) : ?>
                <div class="mod-currentcat__item mod-currentcat__sibling">
                    <a class="mod-currentcat__link" href="<?php echo Route::_(RouteHelper::getArticleRoute($item->id . ':' . $item->alias, $item->catid, $item->language)); ?>">
                        <?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
