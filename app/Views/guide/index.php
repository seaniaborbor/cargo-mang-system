<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>User Guide<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    /* Guide Container */
    .guide-container {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
    }

    /* Sidebar Navigation */
    .guide-sidebar {
        background: white;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        position: sticky;
        top: 20px;
        height: fit-content;
    }

    .guide-sidebar-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f6;
        background: #fafbff;
        border-radius: 16px 16px 0 0;
    }

    .guide-sidebar-header h5 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        color: #1e293b;
    }

    .guide-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .guide-nav li {
        border-bottom: 1px solid #eef2f6;
    }

    .guide-nav li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s;
        font-size: 14px;
    }

    .guide-nav li a i {
        width: 20px;
        color: #667eea;
    }

    .guide-nav li a:hover {
        background: #f8fafc;
        color: #667eea;
    }

    .guide-nav li.active a {
        background: #f0f3ff;
        color: #667eea;
        border-left: 3px solid #667eea;
    }

    /* Main Content */
    .guide-content {
        background: white;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        overflow: hidden;
    }

    .article-header {
        padding: 24px 28px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .article-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .article-header p {
        opacity: 0.9;
        margin: 0;
    }

    .article-body {
        padding: 20px 28px;
    }

    /* Accordion Styles */
    .accordion-guide {
        margin-bottom: 20px;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        overflow: hidden;
    }

    .accordion-header {
        background: #f8fafc;
        padding: 16px 20px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.2s;
        font-weight: 600;
        font-size: 16px;
        color: #1e293b;
    }

    .accordion-header:hover {
        background: #f1f5f9;
    }

    .accordion-header i:first-child {
        margin-right: 10px;
        color: #667eea;
        font-size: 18px;
    }

    .accordion-header .accordion-icon {
        transition: transform 0.2s;
    }

    .accordion-header.active .accordion-icon {
        transform: rotate(180deg);
    }

    .accordion-content {
        display: none;
        padding: 20px;
        border-top: 1px solid #eef2f6;
        background: white;
    }

    .accordion-content.show {
        display: block;
    }

    /* Step Cards */
    .step-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 16px;
        border-left: 3px solid #667eea;
    }

    .step-number {
        display: inline-block;
        background: #667eea;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 8px;
        text-align: center;
        line-height: 24px;
        font-size: 12px;
        font-weight: 600;
        margin-right: 12px;
    }

    .step-title {
        font-weight: 600;
        font-size: 15px;
        color: #1e293b;
    }

    .step-desc {
        margin-top: 8px;
        margin-left: 36px;
        color: #475569;
        font-size: 14px;
        line-height: 1.5;
    }

    .tip-box {
        background: #fef3c7;
        border-radius: 12px;
        padding: 16px 20px;
        margin: 20px 0;
        border-left: 3px solid #f59e0b;
    }

    .tip-box i {
        color: #f59e0b;
        margin-right: 8px;
    }

    .warning-box {
        background: #fee2e2;
        border-radius: 12px;
        padding: 16px 20px;
        margin: 20px 0;
        border-left: 3px solid #ef4444;
    }

    .warning-box i {
        color: #ef4444;
        margin-right: 8px;
    }

    .info-list {
        margin-left: 20px;
        color: #475569;
        line-height: 1.6;
    }

    .info-list li {
        margin-bottom: 8px;
    }

    /* Chat Assistant (same as before) */
    .chat-assistant {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }

    .chat-toggle {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        transition: all 0.2s;
    }

    .chat-toggle:hover {
        transform: scale(1.05);
    }

    .chat-toggle i {
        font-size: 28px;
        color: white;
    }

    .chat-window {
        position: absolute;
        bottom: 80px;
        right: 0;
        width: 380px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        display: none;
        border: 1px solid #eef2f6;
    }

    .chat-window.open {
        display: block;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chat-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-header h6 {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
    }

    .chat-header i {
        cursor: pointer;
        font-size: 18px;
    }

    .chat-messages {
        height: 400px;
        overflow-y: auto;
        padding: 15px;
        background: #fafbff;
    }

    .chat-message {
        margin-bottom: 15px;
        display: flex;
        gap: 10px;
    }

    .chat-message.bot .message-avatar {
        background: #667eea;
    }

    .chat-message.user {
        flex-direction: row-reverse;
    }

    .chat-message.user .message-avatar {
        background: #10b981;
    }

    .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .message-avatar i {
        color: white;
        font-size: 14px;
    }

    .message-bubble {
        max-width: 75%;
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 13px;
        line-height: 1.5;
    }

    .chat-message.bot .message-bubble {
        background: white;
        color: #1e293b;
        border: 1px solid #eef2f6;
    }

    .chat-message.user .message-bubble {
        background: #667eea;
        color: white;
    }

    .chat-input {
        padding: 15px;
        border-top: 1px solid #eef2f6;
        display: flex;
        gap: 10px;
    }

    .chat-input input {
        flex: 1;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        outline: none;
    }

    .chat-input input:focus {
        border-color: #667eea;
    }

    .chat-input button {
        background: #667eea;
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        color: white;
        cursor: pointer;
    }

    .suggestions {
        margin-top: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .suggestion-chip {
        background: #eef2ff;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .suggestion-chip:hover {
        background: #667eea;
        color: white;
    }

    @media (max-width: 768px) {
        .guide-container {
            grid-template-columns: 1fr;
        }

        .guide-sidebar {
            position: relative;
            top: 0;
        }

        .chat-window {
            width: 320px;
            right: -60px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="guide-container">
    <!-- Sidebar Navigation -->
    <div class="guide-sidebar">
        <div class="guide-sidebar-header">
            <h5><i class="bi bi-compass"></i> Guide Contents</h5>
        </div>
        <ul class="guide-nav">
            <li class="active"><a href="#getting-started"><i class="bi bi-rocket"></i> Getting Started</a></li>
            <li><a href="#containers"><i class="bi bi-box"></i> Container Management</a></li>
            <li><a href="#cargo"><i class="bi bi-truck"></i> Cargo Management</a></li>
            <li><a href="#customers"><i class="bi bi-people"></i> Customer Management</a></li>
            <li><a href="#payments"><i class="bi bi-currency-dollar"></i> Payment Management</a></li>
            <li><a href="#reports"><i class="bi bi-graph-up"></i> Reports & Analytics</a></li>
            <li><a href="#dashboard"><i class="bi bi-speedometer2"></i> Dashboard Overview</a></li>
            <li><a href="#faq"><i class="bi bi-question-circle"></i> FAQ</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="guide-content">
        <div class="article-header">
            <h1><i class="bi bi-book"></i> User Guide</h1>
            <p>Complete guide to using the Shipping Container & Cargo Management System</p>
        </div>

        <div class="article-body">
            <!-- Getting Started Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-rocket"></i> Getting Started</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content show">
                    <p>Welcome to the Shipping Container & Cargo Management System! This guide will help you navigate through all the features of the system.</p>
                    
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <span class="step-title">Login to your account</span>
                        <div class="step-desc">Use your username and password provided by your administrator to log in. The system supports three user roles: Admin, Staff, and Viewer.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <span class="step-title">Navigate the Dashboard</span>
                        <div class="step-desc">The dashboard gives you a quick overview of key metrics including total revenue, container status, and recent activities.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <span class="step-title">Explore the Sidebar Menu</span>
                        <div class="step-desc">Use the sidebar to access all modules: Containers, Customers, Cargo, Payments, Reports, and Settings (Admin only).</div>
                    </div>
                    
                    <div class="tip-box">
                        <i class="bi bi-lightbulb"></i> <strong>Pro Tip:</strong> Hover over any card or button to see tooltips explaining their function.
                    </div>
                </div>
            </div>

            <!-- Container Management Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-box"></i> Container Management</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <span class="step-title">Add a New Container</span>
                        <div class="step-desc">Go to Containers → Click "Add Container" → Fill in container number, seal number, loading date, ETA, consignee details → Click Save.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <span class="step-title">Update Container Status</span>
                        <div class="step-desc">Click the status dropdown on any container row → Select new status (LOADING, IN TRANSIT, ARRIVED, DELIVERED, DEPARTED).</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <span class="step-title">View Container Details</span>
                        <div class="step-desc">Click the "View" button (eye icon) to see all cargo items inside the container and complete details.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">4</span>
                        <span class="step-title">Print Container Report</span>
                        <div class="step-desc">On the container view page, click "Print Container" to generate a printable report with all cargo items.</div>
                    </div>
                </div>
            </div>

            <!-- Cargo Management Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-truck"></i> Cargo Management</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <span class="step-title">Add Cargo to Container</span>
                        <div class="step-desc">Go to a Container View → Click "Add Cargo" → Select customer, enter description, quantity, CBM, unit price, amount → Click Save.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <span class="step-title">Multiple Pricing Rows</span>
                        <div class="step-desc">You can add multiple unit price/amount rows for a single cargo item by clicking "Add Pricing Row".</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <span class="step-title">Update Cargo Status</span>
                        <div class="step-desc">Go to Cargo Log → Click the status dropdown → Select PENDING, SHIPPED, ARRIVED, DELIVERED, or RECEIVED.</div>
                    </div>
                    <div class="tip-box">
                        <i class="bi bi-lightbulb"></i> <strong>Note:</strong> When a container status changes to ARRIVED or DELIVERED, all cargo items inside automatically update.
                    </div>
                </div>
            </div>

            <!-- Customer Management Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-people"></i> Customer Management</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <span class="step-title">Add a Customer</span>
                        <div class="step-desc">Go to Customers → Click "Add Customer" → Enter name, phone, email, address → Click Save.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <span class="step-title">View Customer Profile</span>
                        <div class="step-desc">Click "View" on any customer to see their cargo history, payment history, and outstanding balance.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <span class="step-title">Print Customer Receipt</span>
                        <div class="step-desc">In customer view, click "Receipt" next to any cargo to print a detailed receipt.</div>
                    </div>
                </div>
            </div>

            <!-- Payment Management Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-currency-dollar"></i> Payment Management</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <span class="step-title">Record a Payment</span>
                        <div class="step-desc">Go to Payments → Click "Record Payment" → Select customer → Choose cargo → Enter amount (partial or full) → Click Save.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <span class="step-title">Print Payment Receipt</span>
                        <div class="step-desc">In Payments table, click the receipt button (📄 icon) → Click "Print" to print the receipt.</div>
                    </div>
                    <div class="warning-box">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Important:</strong> Reference numbers are auto-generated and cannot be changed.
                    </div>
                </div>
            </div>

            <!-- Reports Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-graph-up"></i> Reports & Analytics</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <span class="step-title">View Reports Dashboard</span>
                        <div class="step-desc">Go to Reports to see revenue charts, container status, top customers, and recent transactions.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <span class="step-title">Use Filters</span>
                        <div class="step-desc">Use date pickers, customer filters, and payment method filters to customize report data.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <span class="step-title">Export Reports</span>
                        <div class="step-desc">Click "Export to Excel" buttons to download reports as CSV files.</div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-speedometer2"></i> Dashboard Overview</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <p>The dashboard gives you a real-time snapshot of your business:</p>
                    <ul class="info-list">
                        <li><strong>Financial Stats</strong> - Total Revenue, Monthly Revenue, Today's Revenue, Outstanding Balance</li>
                        <li><strong>Container Stats</strong> - Total containers, active, in transit, arrived, delivered</li>
                        <li><strong>Cargo Status</strong> - Total items, pending, shipped, received</li>
                        <li><strong>Customer Summary</strong> - Total customers, with balance, fully paid</li>
                        <li><strong>Revenue Chart</strong> - 12-month revenue trend</li>
                        <li><strong>Recent Activity</strong> - Latest user actions</li>
                        <li><strong>Recent Payments</strong> - Latest transactions</li>
                    </ul>
                </div>
            </div>

            <!-- FAQ Accordion -->
            <div class="accordion-guide">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <div><i class="bi bi-question-circle"></i> Frequently Asked Questions</div>
                    <i class="bi bi-chevron-down accordion-icon"></i>
                </div>
                <div class="accordion-content">
                    <div class="step-card">
                        <span class="step-title">❓ How do I change my password?</span>
                        <div class="step-desc">Click "My Profile" in the sidebar → Go to "Change Password" section → Enter current and new password → Click "Change Password".</div>
                    </div>
                    <div class="step-card">
                        <span class="step-title">❓ How do I search for a specific container?</span>
                        <div class="step-desc">Use the search box in the Containers table. You can search by container number or consignee name.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-title">❓ Can I partially pay for a cargo?</span>
                        <div class="step-desc">Yes! When recording a payment, you can enter any amount up to the remaining balance. The system tracks partial payments automatically.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-title">❓ How do I generate a customer statement?</span>
                        <div class="step-desc">Go to Customers → Click "View" on a customer → The page shows all cargo and payment history with outstanding balance.</div>
                    </div>
                    <div class="step-card">
                        <span class="step-title">❓ What do the different statuses mean?</span>
                        <div class="step-desc">
                            <strong>Containers:</strong> LOADING, IN TRANSIT, ARRIVED, DELIVERED, DEPARTED<br>
                            <strong>Cargo:</strong> PENDING, SHIPPED, ARRIVED, DELIVERED, RECEIVED
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chat Assistant -->
<div class="chat-assistant">
    <div class="chat-toggle" onclick="toggleChat()">
        <i class="bi bi-robot"></i>
    </div>
    <div class="chat-window" id="chatWindow">
        <div class="chat-header">
            <h6><i class="bi bi-robot"></i> AI Assistant
                <small class="ms-1" style="font-size: 10px; opacity: 0.8;">
                    <?php
                    $settingModel = new \App\Models\SettingModel();
                    $aiEnabled = $settingModel->get('ai_chat_enabled') == '1';
                    $hasApiKey = !empty($settingModel->get('openrouter_api_key'));
                    if ($aiEnabled && $hasApiKey):
                        ?>
                        <span class="badge bg-success">AI Powered</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Offline Mode</span>
                    <?php endif; ?>
                </small>
            </h6>
            <i class="bi bi-x-lg" onclick="toggleChat()"></i>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-message bot">
                <div class="message-avatar"><i class="bi bi-robot"></i></div>
                <div class="message-bubble">
                    Hello! I'm your AI assistant. Ask me anything about using this system!
                    <div class="suggestions">
                        <span class="suggestion-chip" onclick="askQuestion('How do I add a container?')">📦 Add Container</span>
                        <span class="suggestion-chip" onclick="askQuestion('How to record a payment?')">💰 Record Payment</span>
                        <span class="suggestion-chip" onclick="askQuestion('How to add cargo?')">🚚 Add Cargo</span>
                        <span class="suggestion-chip" onclick="askQuestion('How to generate reports?')">📊 Reports</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Type your question..." onkeypress="handleKeyPress(event)">
            <button onclick="sendMessage()"><i class="bi bi-send"></i></button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let isTyping = false;

    function toggleAccordion(element) {
        element.classList.toggle('active');
        const content = element.nextElementSibling;
        content.classList.toggle('show');
    }

    function toggleChat() {
        document.getElementById('chatWindow').classList.toggle('open');
    }

    function handleKeyPress(event) {
        if (event.key === 'Enter') {
            sendMessage();
        }
    }

    function askQuestion(question) {
        document.getElementById('chatInput').value = question;
        sendMessage();
    }

    function sendMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();

        if (!message) return;

        addMessage(message, 'user');
        input.value = '';
        showTypingIndicator();

        fetch('<?= base_url("guide/getHelp") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'query=' + encodeURIComponent(message) + '&<?= csrf_token() ?>=<?= csrf_hash() ?>'
        })
            .then(response => response.json())
            .then(data => {
                hideTypingIndicator();
                if (data.success) {
                    addMessage(data.response, 'bot');
                } else {
                    addMessage("I'm having trouble connecting. Please try again.", 'bot');
                }
            })
            .catch(error => {
                hideTypingIndicator();
                addMessage("Sorry, I encountered an error. Please try again.", 'bot');
            });
    }

    function addMessage(text, sender) {
        const messagesDiv = document.getElementById('chatMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${sender}`;

        let formattedText = text;
        formattedText = formattedText.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        formattedText = formattedText.replace(/\n/g, '<br>');

        if (sender === 'bot') {
            messageDiv.innerHTML = `
                <div class="message-avatar"><i class="bi bi-robot"></i></div>
                <div class="message-bubble">${formattedText}</div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="message-avatar"><i class="bi bi-person"></i></div>
                <div class="message-bubble">${escapeHtml(text)}</div>
            `;
        }

        messagesDiv.appendChild(messageDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    function showTypingIndicator() {
        const messagesDiv = document.getElementById('chatMessages');
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chat-message bot';
        typingDiv.id = 'typingIndicator';
        typingDiv.innerHTML = `
            <div class="message-avatar"><i class="bi bi-robot"></i></div>
            <div class="message-bubble"><span class="typing-dots">...</span></div>
        `;
        messagesDiv.appendChild(typingDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    function hideTypingIndicator() {
        const indicator = document.getElementById('typingIndicator');
        if (indicator) indicator.remove();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('.guide-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const target = document.getElementById(targetId);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
                document.querySelectorAll('.guide-nav li').forEach(li => li.classList.remove('active'));
                this.parentElement.classList.add('active');
            }
        });
    });
</script>
<?= $this->endSection() ?>