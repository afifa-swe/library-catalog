<?php

namespace app\assets;

use yii\web\AssetBundle;

class AuthorsPickerAsset extends AssetBundle
{
    public $sourcePath = '@webroot/widgets/authors-picker/dist';
    public $js = [
        ['authors-picker.js', 'defer' => true],
    ];
    public $depends = [
        'yii\bootstrap5\BootstrapAsset',
    ];
}
