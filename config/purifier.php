<?php

/*
| HTMLPurifier settings used by clean() when rendering post bodies.
|
| The "default" profile allows everything the Summernote editor produces
| (headings, lists, code blocks, tables, colours, images, YouTube/Vimeo
| embeds) while removing scripts, event handlers and other unsafe markup.
*/

return [
    'encoding' => 'UTF-8',
    'finalize' => true,
    'ignoreNonStrings' => false,
    'cachePath' => storage_path('app/purifier'),
    'cacheFileMode' => 0755,
    'settings' => [
        'default' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => implode(',', [
                'h1[style]', 'h2[style]', 'h3[style]', 'h4[style]', 'h5[style]', 'h6[style]',
                'p[style]', 'div[style]', 'span[style]', 'br', 'hr',
                'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'sub', 'sup', 'small',
                'font[color|face|size]',
                'blockquote[style]', 'pre[style]', 'code',
                'ul[style]', 'ol[style]', 'li[style]',
                'a[href|title|target]',
                'img[src|alt|title|width|height|style]',
                'table[style|class|border|width]', 'thead', 'tbody', 'tfoot', 'tr[style]',
                'th[style|colspan|rowspan]', 'td[style|colspan|rowspan]', 'caption',
                'iframe[src|width|height|frameborder|class]',
            ]),
            'CSS.AllowedProperties' => implode(',', [
                'font', 'font-size', 'font-weight', 'font-style', 'font-family',
                'text-decoration', 'text-align', 'line-height',
                'color', 'background-color',
                'width', 'height', 'max-width', 'float',
                'margin', 'margin-left', 'margin-right', 'margin-top', 'margin-bottom',
                'padding', 'padding-left', 'padding-right', 'padding-top', 'padding-bottom',
                'border', 'border-collapse', 'vertical-align',
            ]),
            // Images pasted into Summernote are stored inline as data: URIs.
            // HTMLPurifier only accepts image data: URIs (png, gif, jpeg).
            'URI.AllowedSchemes' => ['http' => true, 'https' => true, 'mailto' => true, 'data' => true],
            'Attr.AllowedFrameTargets' => ['_blank'],
            'HTML.SafeIframe' => true,
            'URI.SafeIframeRegexp' => '%^(https?:)?//(www\.youtube(-nocookie)?\.com/embed/|player\.vimeo\.com/video/)%',
            'Attr.DefaultImageAlt' => '',
            'AutoFormat.RemoveEmpty' => false,
        ],
    ],
];
