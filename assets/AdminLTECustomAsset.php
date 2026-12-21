<?php

/**
 * Compatibility css file
 */

namespace drodata\assets;

use Yii;
use drodata\web\AssetBundle;

class AdminLTECustomAsset extends AssetBundle
{
    public $sourcePath = '@drodata/adminlte/dist/';
    public $js = ['js/app.min.js'];
    // in init() below
    //public $css = [];
    public $appendMd5Hash = true;
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        'yii\bootstrap\BootstrapPluginAsset',
        'drodata\assets\FontAwesomeAsset',
        'drodata\assets\AdminLTEWithoutGoogleFontAsset',
        'drodata\slimscroll\SlimScrollAsset',
    ];
    public function init()
    {
        parent::init();

        $skin = empty(Yii::$app->params['skin']) ? 'blue' : Yii::$app->params['skin'];
        $this->css = [
            'css/custom.css',
            'css/skin-' . $skin . '.css',
        ];
    }
}
