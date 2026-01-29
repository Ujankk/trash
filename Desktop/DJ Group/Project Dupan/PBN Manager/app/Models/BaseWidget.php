<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseWidget extends Model
{
    use \Sushi\Sushi;

    protected static $rows = [
        [
            'id' => 1,
            'name' => 'widget_block',
            'title' => 'Block'
        ],
        [
            'id' => 2,
            'name' => 'widget_recent-posts',
            'title' => 'Recent Posts',
        ],
        [
            'id' => 3,
            'name' => 'widget_categories',
            'title' => 'Categories',
        ],
        [
            'id' => 4,
            'name' => 'widget_tag_cloud',
            'title' => 'Tags',
        ],
        [
            'id' => 5,
            'name' => 'widget_text',
            'title' => 'Text',
        ],
        // [
        //     'id' => 1,
        //     'name' => 'recent-post',
        //     'label' => 'Recent Posts',
        //     'number' => 2,
        //     'content' => '
        //     <!-- wp:group -->
        //     <div class="wp-block-group"><!-- wp:heading -->
        //     <h2 class="wp-block-heading">{TITLE}</h2>
        //     <!-- /wp:heading -->
        //     <!-- wp:latest-posts /--></div>
        //     <!-- /wp:group -->
        //     ',
        // ],
        // [
        //     'id' => 2,
        //     'name' => 'categories',
        //     'label' => 'Categories',
        //     'number' => 3,
        //     'content' => '
        //     <!-- wp:group -->
        //     <div class="wp-block-group"><!-- wp:heading -->
        //     <h2 class="wp-block-heading">{TITLE}</h2>
        //     <!-- /wp:heading -->

        //     <!-- wp:categories /--></div>
        //     <!-- /wp:group -->
        //     ',
        // ],
        // [
        //     'id' => 3,
        //     'name' => 'tags',
        //     'label' => 'Tags',
        //     'number' => 4,
        //     'content' => '
        //     <!-- wp:group -->
        //     <div class="wp-block-group"><!-- wp:heading -->
        //     <h2 class="wp-block-heading">{TITLE}</h2>
        //     <!-- /wp:heading -->

        //     <!-- wp:tag-cloud /--></div>
        //     <!-- /wp:group -->
        //     ',
        // ],
        // [
        //     'id' => 4,
        //     'name' => 'partner',
        //     'label' => 'Partner',
        //     'number' => 5,
        //     'content' => '
        //     <!-- wp:group -->
        //     <div class="wp-block-group"><!-- wp:heading -->
        //     <h2 class="wp-block-heading">{TITLE}</h2>
        //     <!-- /wp:heading -->

        //     <!-- wp:paragraph -->
        //     <p>{DESCRIPTION}</p>
        //     <!-- /wp:paragraph --></div>
        //     <!-- /wp:group -->
        //     ',
        // ],
    ];

    public function getRows()
    {
        return self::$rows;
    }

    public function format($label, $description = null)
    {
        $content = $this->content;
        $content = str_replace('{TITLE}', $label, $content);
        if ($description) {
            $content = str_replace('{DESCRIPTION}', $description, $content);
        }
        return [
            'content' => $content
        ];
    }
}
