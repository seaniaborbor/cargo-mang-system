<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>System Settings<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .settings-section {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e9ecef;
    }
    .section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f0;
        color: #2c3e50;
    }
    .section-title i {
        margin-right: 8px;
        color: #667eea;
    }
    .form-label {
        font-weight: 500;
        font-size: 13px;
        margin-bottom: 6px;
        color: #495057;
    }
    .help-text {
        font-size: 11px;
        color: #6c757d;
        margin-top: 4px;
    }
    .btn-save {
        padding: 10px 30px;
    }
    .divider {
        margin: 15px 0;
        border-top: 1px solid #e9ecef;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-gear"></i> System Settings</h2>
        <p class="text-muted mb-0">Configure system preferences and company information</p>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle"></i> Please fix the following errors:
        <ul class="mb-0 mt-2">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('settings/update') ?>" method="post">
    <?= csrf_field() ?>
    
    <!-- Section 1: Company Information -->
    <div class="settings-section">
        <div class="section-title">
            <i class="bi bi-building"></i> Company Information
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" value="<?= $settings['company_name'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Company Logo URL</label>
                <input type="text" name="company_logo" class="form-control" value="<?= $settings['company_logo'] ?>" placeholder="https://...">
                <div class="help-text">Optional: URL to company logo image</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Company Phone</label>
                <input type="text" name="company_phone" class="form-control" value="<?= $settings['company_phone'] ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Company Email</label>
                <input type="email" name="company_email" class="form-control" value="<?= $settings['company_email'] ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Company Website</label>
                <input type="url" name="company_website" class="form-control" value="<?= $settings['company_website'] ?>" placeholder="https://...">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tax ID / Registration No</label>
                <input type="text" name="company_tax_id" class="form-control" value="<?= $settings['company_tax_id'] ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Company Address</label>
                <textarea name="company_address" class="form-control" rows="2"><?= $settings['company_address'] ?></textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Invoice Footer Text</label>
                <textarea name="invoice_footer" class="form-control" rows="2"><?= $settings['invoice_footer'] ?></textarea>
                <div class="help-text">Text shown at the bottom of invoices and receipts</div>
            </div>
        </div>
    </div>
    
    <!-- Section 2: Currency & Rate -->
    <div class="settings-section">
        <div class="section-title">
            <i class="bi bi-currency-dollar"></i> Currency & Rate
        </div>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Currency Code</label>
                <select name="currency" class="form-select">
                    <option value="USD" <?= $settings['currency'] == 'USD' ? 'selected' : '' ?>>USD - US Dollar</option>
                    <option value="EUR" <?= $settings['currency'] == 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                    <option value="GBP" <?= $settings['currency'] == 'GBP' ? 'selected' : '' ?>>GBP - British Pound</option>
                    <option value="LRD" <?= $settings['currency'] == 'LRD' ? 'selected' : '' ?>>LRD - Liberian Dollar</option>
                </select>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Currency Symbol</label>
                <input type="text" name="currency_symbol" class="form-control" value="<?= $settings['currency_symbol'] ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Symbol Position</label>
                <select name="currency_position" class="form-select">
                    <option value="before" <?= $settings['currency_position'] == 'before' ? 'selected' : '' ?>>Before amount ($100)</option>
                    <option value="after" <?= $settings['currency_position'] == 'after' ? 'selected' : '' ?>>After amount (100$)</option>
                </select>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Decimal Places</label>
                <input type="number" name="decimal_places" class="form-control" value="<?= $settings['decimal_places'] ?>" step="0" min="0" max="4">
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Thousand Separator</label>
                <input type="text" name="thousand_separator" class="form-control" value="<?= $settings['thousand_separator'] ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">CBM Rate (per m³)</label>
                <input type="number" name="cbm_rate" class="form-control" step="0.01" value="<?= $settings['cbm_rate'] ?>" required>
                <div class="help-text">Default rate for calculating cargo amounts</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Date Format</label>
                <select name="date_format" class="form-select">
                    <option value="d M Y" <?= $settings['date_format'] == 'd M Y' ? 'selected' : '' ?>>15 Jan 2024</option>
                    <option value="d/m/Y" <?= $settings['date_format'] == 'd/m/Y' ? 'selected' : '' ?>>15/01/2024</option>
                    <option value="m/d/Y" <?= $settings['date_format'] == 'm/d/Y' ? 'selected' : '' ?>>01/15/2024</option>
                    <option value="Y-m-d" <?= $settings['date_format'] == 'Y-m-d' ? 'selected' : '' ?>>2024-01-15</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Timezone</label>
                <select name="timezone" class="form-select">
                    <option value="UTC" <?= $settings['timezone'] == 'UTC' ? 'selected' : '' ?>>UTC</option>
                    <option value="America/New_York" <?= $settings['timezone'] == 'America/New_York' ? 'selected' : '' ?>>Eastern Time</option>
                    <option value="America/Chicago" <?= $settings['timezone'] == 'America/Chicago' ? 'selected' : '' ?>>Central Time</option>
                    <option value="America/Denver" <?= $settings['timezone'] == 'America/Denver' ? 'selected' : '' ?>>Mountain Time</option>
                    <option value="America/Los_Angeles" <?= $settings['timezone'] == 'America/Los_Angeles' ? 'selected' : '' ?>>Pacific Time</option>
                    <option value="Africa/Monrovia" <?= $settings['timezone'] == 'Africa/Monrovia' ? 'selected' : '' ?>>Monrovia</option>
                </select>
            </div>
        </div>
    </div>
    
 <!-- SMTP Settings -->
<div class="settings-section">
    <div class="section-title">
        <i class="bi bi-envelope"></i> Email (SMTP) Settings
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">SMTP Host</label>
            <input type="text" name="smtp_host" class="form-control" value="<?= $settings['smtp_host'] ?>" placeholder="localhost or smtp.gmail.com">
            <div class="help-text">e.g., localhost, smtp.gmail.com, mail.yourdomain.com</div>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">SMTP Port</label>
            <input type="text" name="smtp_port" class="form-control" value="<?= $settings['smtp_port'] ?>" placeholder="1025, 587, 465">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Encryption</label>
            <select name="smtp_encryption" class="form-select">
                <option value="none" <?= ($settings['smtp_encryption'] ?? '') == 'none' ? 'selected' : '' ?>>None</option>
                <option value="tls" <?= ($settings['smtp_encryption'] ?? '') == 'tls' ? 'selected' : '' ?>>TLS</option>
                <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' ?>>SSL</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">SMTP Username</label>
            <input type="text" name="smtp_user" class="form-control" value="<?= $settings['smtp_user'] ?>" placeholder="username or email">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">SMTP Password</label>
            <input type="password" name="smtp_pass" class="form-control" value="<?= $settings['smtp_pass'] ?>" placeholder="******">
            <div class="help-text">Leave blank to keep current password</div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">From Name</label>
            <input type="text" name="email_from_name" class="form-control" value="<?= $settings['email_from_name'] ?>" placeholder="Your Company Name">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">From Address</label>
            <input type="email" name="email_from_address" class="form-control" value="<?= $settings['email_from_address'] ?>" placeholder="noreply@yourcompany.com">
        </div>
    </div>
</div>
    
    <!-- Section 4: System Performance -->
    <div class="settings-section">
        <div class="section-title">
            <i class="bi bi-speedometer2"></i> System Performance
        </div>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Auto Backup</label>
                <select name="backup_auto" class="form-select">
                    <option value="1" <?= $settings['backup_auto'] == '1' ? 'selected' : '' ?>>Enabled</option>
                    <option value="0" <?= $settings['backup_auto'] == '0' ? 'selected' : '' ?>>Disabled</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Backup Frequency</label>
                <select name="backup_frequency" class="form-select">
                    <option value="daily" <?= $settings['backup_frequency'] == 'daily' ? 'selected' : '' ?>>Daily</option>
                    <option value="weekly" <?= $settings['backup_frequency'] == 'weekly' ? 'selected' : '' ?>>Weekly</option>
                    <option value="monthly" <?= $settings['backup_frequency'] == 'monthly' ? 'selected' : '' ?>>Monthly</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Backup Time</label>
                <input type="time" name="backup_time" class="form-control" value="<?= $settings['backup_time'] ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end mb-3">
                <a href="<?= base_url('settings/backup') ?>" class="btn btn-outline-primary w-100">
                    <i class="bi bi-download"></i> Backup Now
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Log Retention (days)</label>
                <input type="number" name="log_retention_days" class="form-control" value="<?= $settings['log_retention_days'] ?>">
                <div class="help-text">Delete activity logs older than X days</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Session Timeout (seconds)</label>
                <input type="number" name="session_timeout" class="form-control" value="<?= $settings['session_timeout'] ?>">
                <div class="help-text">Auto logout after inactivity</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Items Per Page</label>
                <input type="number" name="items_per_page" class="form-control" value="<?= $settings['items_per_page'] ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Cache Enabled</label>
                <select name="cache_enabled" class="form-select">
                    <option value="1" <?= $settings['cache_enabled'] == '1' ? 'selected' : '' ?>>Enabled</option>
                    <option value="0" <?= $settings['cache_enabled'] == '0' ? 'selected' : '' ?>>Disabled</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Debug Mode</label>
                <select name="debug_mode" class="form-select">
                    <option value="1" <?= $settings['debug_mode'] == '1' ? 'selected' : '' ?>>Enabled</option>
                    <option value="0" <?= $settings['debug_mode'] == '0' ? 'selected' : '' ?>>Disabled</option>
                </select>
                <div class="help-text">Show error details (disable in production)</div>
            </div>
        </div>
    </div>

    <!-- Section 5: AI & API Settings -->
<div class="settings-section">
    <div class="section-title">
        <i class="bi bi-robot"></i> AI Assistant Settings
    </div>
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                Configure OpenRouter API to enable the AI chat assistant. Get your API key from <a href="https://openrouter.io/" target="_blank">OpenRouter.io</a>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Enable AI Chat Assistant</label>
            <select name="ai_chat_enabled" class="form-select">
                <option value="1" <?= ($settings['ai_chat_enabled'] ?? '1') == '1' ? 'selected' : '' ?>>Enabled</option>
                <option value="0" <?= ($settings['ai_chat_enabled'] ?? '1') == '0' ? 'selected' : '' ?>>Disabled</option>
            </select>
            <div class="help-text">Turn on/off the AI chat assistant in the User Guide</div>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">OpenRouter API Key</label>
            <input type="password" name="openrouter_api_key" class="form-control" value="<?= $settings['openrouter_api_key'] ?>" placeholder="sk-or-v1-...">
            <div class="help-text">Your OpenRouter API key. Get one at <a href="https://openrouter.io/keys" target="_blank">https://openrouter.io/keys</a></div>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">AI Model</label>
            <select name="openrouter_model" class="form-select">
                <option value="deepseek/deepseek-chat" <?= ($settings['openrouter_model'] ?? '') == 'deepseek/deepseek-chat' ? 'selected' : '' ?>>DeepSeek Chat (Recommended)</option>
                <option value="openai/gpt-3.5-turbo" <?= ($settings['openrouter_model'] ?? '') == 'openai/gpt-3.5-turbo' ? 'selected' : '' ?>>GPT-3.5 Turbo</option>
                <option value="openai/gpt-4" <?= ($settings['openrouter_model'] ?? '') == 'openai/gpt-4' ? 'selected' : '' ?>>GPT-4 (Premium)</option>
                <option value="anthropic/claude-3-haiku" <?= ($settings['openrouter_model'] ?? '') == 'anthropic/claude-3-haiku' ? 'selected' : '' ?>>Claude 3 Haiku</option>
                <option value="google/gemini-pro" <?= ($settings['openrouter_model'] ?? '') == 'google/gemini-pro' ? 'selected' : '' ?>>Gemini Pro</option>
                <option value="meta-llama/llama-3-8b-instruct" <?= ($settings['openrouter_model'] ?? '') == 'meta-llama/llama-3-8b-instruct' ? 'selected' : '' ?>>Llama 3 (8B)</option>
            </select>
            <div class="help-text">Select the AI model to use for the chat assistant</div>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">System Prompt</label>
            <textarea name="ai_system_prompt" class="form-control" rows="4"><?= $settings['ai_system_prompt'] ?></textarea>
            <div class="help-text">Instructions for the AI assistant on how to behave</div>
        </div>
        <div class="col-md-12 mb-3">
            <button type="button" id="testApiKey" class="btn btn-outline-primary">
                <i class="bi bi-plug"></i> Test API Connection
            </button>
            <span id="testResult" class="ms-2"></span>
        </div>
    </div>
</div>
    
    <!-- Save Button -->
    <div class="text-end mt-3">
        <button type="submit" class="btn btn-primary btn-save">
            <i class="bi bi-save"></i> Save All Settings
        </button>
    </div>
</form>


<script>
// Test API Key functionality
$('#testApiKey').click(function() {
    const apiKey = $('input[name="openrouter_api_key"]').val();
    const model = $('select[name="openrouter_model"]').val();
    
    if (!apiKey) {
        $('#testResult').html('<span class="text-danger"><i class="bi bi-exclamation-circle"></i> Please enter an API key first</span>');
        return;
    }
    
    $('#testResult').html('<span class="text-info"><i class="bi bi-hourglass-split"></i> Testing connection...</span>');
    
    $.ajax({
        url: '<?= base_url("settings/testApi") ?>',
        type: 'POST',
        data: {
            api_key: apiKey,
            model: model,
            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#testResult').html('<span class="text-success"><i class="bi bi-check-circle"></i> Connection successful! ' + response.message + '</span>');
            } else {
                $('#testResult').html('<span class="text-danger"><i class="bi bi-x-circle"></i> ' + response.message + '</span>');
            }
        },
        error: function() {
            $('#testResult').html('<span class="text-danger"><i class="bi bi-x-circle"></i> Connection failed. Please check your API key.</span>');
        }
    });
});
</script>

<?= $this->endSection() ?>