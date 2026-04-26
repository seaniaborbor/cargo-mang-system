<?php

namespace App\Controllers;

class Guide extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'User Guide - How to Use the System'
        ];
        
        return view('guide/index', $data);
    }
    
   public function getHelp()
{
    $query = $this->request->getPost('query');
    
    // Get API settings
    $settingModel = new \App\Models\SettingModel();
    $apiKey = $settingModel->get('openrouter_api_key');
    $model = $settingModel->get('openrouter_model') ?: 'deepseek/deepseek-chat';
    $aiEnabled = $settingModel->get('ai_chat_enabled') == '1';
    $systemPrompt = $settingModel->get('ai_system_prompt');
    
    // If AI is enabled and API key exists, use real AI
    if ($aiEnabled && !empty($apiKey)) {
        $response = $this->callOpenRouterAPI($query, $apiKey, $model, $systemPrompt);
        if ($response) {
            return $this->response->setJSON([
                'success' => true,
                'response' => $response
            ]);
        }
    }
    
    // Fallback to local responses
    $fallbackResponse = $this->getFallbackResponse($query);
    
    return $this->response->setJSON([
        'success' => true,
        'response' => $fallbackResponse
    ]);
}

private function callOpenRouterAPI($query, $apiKey, $model, $systemPrompt)
{
    $systemPrompt = $systemPrompt ?: "You are a helpful assistant for a Shipping Container and Cargo Management System. Help users with questions about containers, cargo, payments, customers, and reports. Keep answers concise and helpful.";
    
    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: ' . base_url(),
        'X-Title: Shipping Cargo Management'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'model' => $model,
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $query]
        ],
        'max_tokens' => 500,
        'temperature' => 0.7
    ]));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if (isset($data['choices'][0]['message']['content'])) {
            return $data['choices'][0]['message']['content'];
        }
    }
    
    return null;
}

private function getFallbackResponse($query)
{
    $queryLower = strtolower($query);
    
    $responses = [
        'container' => "📦 **How to manage Containers:**\n\n1. Go to **Containers** menu\n2. Click **Add Container**\n3. Fill in container number, seal number, loading date, ETA\n4. Select status (LOADING, IN TRANSIT, ARRIVED, DELIVERED, DEPARTED)\n5. Click **Save**\n\nYou can also edit, view details, and delete containers.\n\n💡 **Tip:** Use the status dropdown to quickly update container status.",
        
        'cargo' => "🚚 **How to add Cargo:**\n\n1. Go to a **Container View**\n2. Click **Add Cargo**\n3. Select customer from dropdown\n4. Enter cargo number, description, quantity, CBM\n5. Add unit price and amount (can add multiple rows)\n6. Enter total CBM and total USD\n7. Click **Save**\n\n💡 **Tip:** When container status changes to ARRIVED, all cargo items update automatically.",
        
        'payment' => "💰 **How to record a Payment:**\n\n1. Go to **Payments** menu\n2. Click **Record Payment**\n3. Select customer\n4. Choose cargo to pay\n5. Enter amount (partial or full payment supported)\n6. Select payment method\n7. Click **Save**\n\n📝 **Note:** Reference number is auto-generated and cannot be changed.",
        
        'customer' => "👤 **How to manage Customers:**\n\n1. Go to **Customers** menu\n2. Click **Add Customer**\n3. Enter customer name, phone, email, address\n4. Click **Save**\n\n📊 You can view customer details, see cargo history, payment history, and outstanding balance.",
        
        'report' => "📊 **How to generate Reports:**\n\n1. Go to **Reports** menu\n2. Use filters: date range, customer, payment method\n3. Click **Apply Filters**\n4. View revenue chart, container status, top customers\n5. Export reports using **Export to Excel** buttons",
        
        'status' => "🔄 **How to update Status:**\n\n**Container Status:**\n- Go to Containers → Click status dropdown\n- Select: LOADING, IN TRANSIT, ARRIVED, DELIVERED, DEPARTED\n\n**Cargo Status:**\n- Go to Cargo Log → Click status dropdown\n- Select: PENDING, SHIPPED, ARRIVED, DELIVERED, RECEIVED",
        
        'receipt' => "🧾 **How to print Receipt:**\n\n**Payment Receipt:**\n1. Go to **Payments**\n2. Click the **Receipt** button (📄 icon)\n3. Click **Print**\n\n**Cargo Receipt:**\n1. Go to **Cargo Log**\n2. Click the **$** button on any cargo\n3. Click **Print**\n\n💡 Company logo and details appear automatically on receipts.",
        
        'outstanding' => "💰 **Outstanding Balance:**\n\nThe outstanding balance shows how much a customer owes. It's calculated as:\n\n**Total Cargo Value - Total Payments = Outstanding Balance**\n\nYou can view this on:\n- Customer profile page\n- Reports dashboard\n- Customer outstanding report\n\nTo reduce outstanding balance, record a payment against the cargo.",
        
        'help' => "💡 **I can help you with:**\n\n• 📦 **Containers** - Add, edit, track status\n• 🚚 **Cargo** - Add cargo items, pricing\n• 💰 **Payments** - Record partial/full payments  \n• 👤 **Customers** - Manage customer accounts\n• 📊 **Reports** - Generate insights\n• 🧾 **Receipts** - Print professional receipts\n\nWhat would you like to learn about?"
    ];
    
    foreach ($responses as $key => $response) {
        if (strpos($queryLower, $key) !== false) {
            return $response;
        }
    }
    
    return $responses['help'];
}
}