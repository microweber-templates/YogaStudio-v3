<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yoga Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/yogastudio.css') }}" type="text/css">

    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="YogaStudio">

    <header class="yoga-masthead">
        <div class="edit" rel="global" field="header">
            <div class="position-relative mw-header-sticky-nav">
                <div class="navigation-holder">
                    <module type="layouts" template="menus/skin-1" template-filter="menus" id="header-layout"/>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="header/skin-2"/>
            <module type="layouts" template="titles/skin-1"/>
            <module type="layouts" template="content/skin-10"/>
            <module type="layouts" template="titles/skin-8"/>
            <module type="layouts" template="content/skin-6"/>
            <module type="layouts" template="titles/skin-2"/>
            <module type="layouts" template="gallery/skin-15"/>
            <module type="layouts" template="titles/skin-1"/>
            <module type="layouts" template="features/skin-39"/>
            <module type="layouts" template="titles/skin-2"/>
            <module type="layouts" template="gallery/skin-19"/>
            <module type="layouts" template="contacts/skin-1"/>
        </div>
    </main>

    <footer class="yoga-footer">
        <div class="edit" rel="global" field="footer">
            <module type="layouts" template="footers/skin-19" id="footer-layout" template-filter="footers"/>
        </div>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top">
        <i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i>
    </button>

</body>
</html>
