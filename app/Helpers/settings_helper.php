<?php

use App\Models\SettingModel;

function getCompanySetting($key, $default = '')
{
    $settingModel = new SettingModel();
    $value = $settingModel->get($key);
    return $value !== null ? $value : $default;
}

function getAllCompanySettings()
{
    $settingModel = new SettingModel();
    $dbSettings = $settingModel->findAll();
    $settings = [];
    
    foreach ($dbSettings as $setting) {
        $settings[$setting['setting_key']] = $setting['setting_value'];
    }
    
    return $settings;
}