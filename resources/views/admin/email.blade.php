@extends('layouts.admin')

@section('title', 'Email Trigger - Invoice Portal Pro')
@section('page-title', 'Email Trigger')
@section('page-description', 'Send professional invoice emails with preview')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Email Composer -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Compose Email</h2>
        
        <form class="space-y-6">
            <!-- Recipients -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">To</label>
                <div class="flex flex-wrap gap-2 p-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 min-h-[2.5rem]" id="recipientChips">
                    <!-- Default recipient -->
                    <div class="recipient-chip flex items-center space-x-2 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 px-3 py-1 rounded-full text-sm">
                        <span>contact@techcorp.com</span>
                        <button type="button" onclick="removeRecipient(this)" class="hover:text-red-600 dark:hover:text-red-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <input type="email" id="recipientInput" placeholder="Add recipient email..." class="w-full mt-2 px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Subject -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Subject</label>
                <input type="text" id="emailSubject" value="Invoice INV-2024-001 - Web Development Services" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Email Body -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Message</label>
                <textarea id="emailBody" rows="12" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent font-mono text-sm" placeholder="Compose your email message...">Dear TechCorp Inc,

I hope this email finds you well. Please find attached invoice INV-2024-001 for the web development services completed.

Invoice Details:
- Invoice ID: INV-2024-001
- Amount: $5,420.00
- Due Date: February 15, 2024
- Services: Web Development Services

Invoice Breakdown:
- Frontend Development: 40 hours × $85/hr = $3,400.00
- Backend API Development: 20 hours × $95/hr = $1,900.00
- Testing & QA: 4 hours × $75/hr = $300.00

Total Amount: $5,420.00

Payment Instructions:
Please remit payment within 30 days of the invoice date. You can pay via:
- Bank Transfer: Account details provided in invoice
- Online Payment: Link provided in invoice
- Check: Payable to [Your Company Name]

If you have any questions regarding this invoice or need any clarification, please don't hesitate to contact me.

Thank you for your business!

Best regards,
[Your Name]
[Your Company]
[Your Contact Information]</textarea>
            </div>

            <!-- Email Options -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" checked class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 focus:ring-2">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Send copy to myself</span>
                    </label>
                </div>
                <div>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 focus:ring-2">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Request read receipt</span>
                    </label>
                </div>
            </div>

            <!-- Send Button -->
            <button type="button" onclick="sendEmail()" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white py-4 rounded-xl font-semibold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <span class="flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Send Invoice Email
                </span>
            </button>
        </form>
    </div>

    <!-- Email Preview -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Email Preview</h2>
            <button onclick="refreshPreview()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </button>
        </div>

        <!-- Email Header -->
        <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 mb-4">
            <div class="space-y-2 text-sm">
                <div class="flex">
                    <span class="font-medium text-slate-600 dark:text-slate-400 w-16">From:</span>
                    <span class="text-slate-800 dark:text-white">admin@invoiceportal.com</span>
                </div>
                <div class="flex">
                    <span class="font-medium text-slate-600 dark:text-slate-400 w-16">To:</span>
                    <span class="text-slate-800 dark:text-white" id="previewRecipients">contact@techcorp.com</span>
                </div>
                <div class="flex">
                    <span class="font-medium text-slate-600 dark:text-slate-400 w-16">Subject:</span>
                    <span class="text-slate-800 dark:text-white" id="previewSubject">Invoice INV-2024-001 - Web Development Services</span>
                </div>
            </div>
        </div>

        <!-- Email Body Preview -->
        <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-700 min-h-[400px] overflow-y-auto">
            <div id="previewBody" class="text-slate-800 dark:text-white whitespace-pre-wrap text-sm leading-relaxed">
                Dear TechCorp Inc,

I hope this email finds you well. Please find attached invoice INV-2024-001 for the web development services completed.

Invoice Details:
- Invoice ID: INV-2024-001
- Amount: $5,420.00
- Due Date: February 15, 2024
- Services: Web Development Services

Invoice Breakdown:
- Frontend Development: 40 hours × $85/hr = $3,400.00
- Backend API Development: 20 hours × $95/hr = $1,900.00
- Testing & QA: 4 hours × $75/hr = $300.00

Total Amount: $5,420.00

Payment Instructions:
Please remit payment within 30 days of the invoice date. You can pay via:
- Bank Transfer: Account details provided in invoice
- Online Payment: Link provided in invoice
- Check: Payable to [Your Company Name]

If you have any questions regarding this invoice or need any clarification, please don't hesitate to contact me.

Thank you for your business!

Best regards,
[Your Name]
[Your Company]
[Your Contact Information]
            </div>
        </div>

        <!-- Preview Actions -->
        <div class="mt-6 flex space-x-3">
            <button class="flex-1 glass dark:glass-dark text-slate-700 dark:text-slate-300 py-3 rounded-xl font-semibold hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                Save Template
            </button>
            <button class="flex-1 glass dark:glass-dark text-slate-700 dark:text-slate-300 py-3 rounded-xl font-semibold hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                Print Preview
            </button>
        </div>
    </div>
</div>

<!-- Email Templates -->
<div class="mt-8 floating-card glass dark:glass-dark rounded-3xl p-8">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Email Templates</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Template 1 -->
        <div class="template-card glass dark:glass-dark rounded-xl p-4 hover:bg-white/10 dark:hover:bg-black/10 transition-all duration-300 cursor-pointer" onclick="loadTemplate('professional')">
            <h3 class="font-semibold text-slate-800 dark:text-white mb-2">Professional</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mb-3">Formal business communication style</p>
            <div class="text-xs text-slate-500 dark:text-slate-500 bg-slate-100 dark:bg-slate-800 rounded p-2 font-mono">
                Dear [Client Name],<br>
                Please find attached invoice...<br>
                Best regards,
            </div>
        </div>

        <!-- Template 2 -->
        <div class="template-card glass dark:glass-dark rounded-xl p-4 hover:bg-white/10 dark:hover:bg-black/10 transition-all duration-300 cursor-pointer" onclick="loadTemplate('friendly')">
            <h3 class="font-semibold text-slate-800 dark:text-white mb-2">Friendly</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mb-3">Warm and approachable tone</p>
            <div class="text-xs text-slate-500 dark:text-slate-500 bg-slate-100 dark:bg-slate-800 rounded p-2 font-mono">
                Hi [Client Name]!<br>
                Hope you're doing well...<br>
                Thanks!
            </div>
        </div>

        <!-- Template 3 -->
        <div class="template-card glass dark:glass-dark rounded-xl p-4 hover:bg-white/10 dark:hover:bg-black/10 transition-all duration-300 cursor-pointer" onclick="loadTemplate('reminder')">
            <h3 class="font-semibold text-slate-800 dark:text-white mb-2">Payment Reminder</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mb-3">Gentle payment reminder</p>
            <div class="text-xs text-slate-500 dark:text-slate-500 bg-slate-100 dark:bg-slate-800 rounded p-2 font-mono">
                Dear [Client Name],<br>
                This is a friendly reminder...<br>
                Thank you,
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Recipient input
    $('#recipientInput').keypress(function(e) {
        if (e.which === 13 || e.which === 44) { // Enter or comma
            e.preventDefault();
            addRecipient();
        }
    });

    // Real-time preview updates
    $('#emailSubject').on('input', updatePreview);
    $('#emailBody').on('input', updatePreview);
});

function addRecipient() {
    const email = $('#recipientInput').val().trim();
    if (email && email.includes('@')) {
        const chipHtml = `
            <div class="recipient-chip flex items-center space-x-2 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 px-3 py-1 rounded-full text-sm">
                <span>${email}</span>
                <button type="button" onclick="removeRecipient(this)" class="hover:text-red-600 dark:hover:text-red-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
        $('#recipientChips').append(chipHtml);
        $('#recipientInput').val('');
        updatePreview();
    }
}

function removeRecipient(button) {
    $(button).closest('.recipient-chip').remove();
    updatePreview();
}

function updatePreview() {
    // Update subject
    $('#previewSubject').text($('#emailSubject').val());
    
    // Update body
    $('#previewBody').text($('#emailBody').val());
    
    // Update recipients
    const recipients = [];
    $('.recipient-chip span').each(function() {
        recipients.push($(this).text());
    });
    $('#previewRecipients').text(recipients.join(', '));
}

function refreshPreview() {
    updatePreview();
    
    // Add refresh animation
    $('#previewBody').addClass('opacity-50');
    setTimeout(() => {
        $('#previewBody').removeClass('opacity-50');
    }, 200);
}

function loadTemplate(templateType) {
    const templates = {
        professional: {
            subject: 'Invoice [INVOICE_ID] - [SERVICE_DESCRIPTION]',
            body: `Dear [Client Name],

I hope this email finds you well. Please find attached invoice [INVOICE_ID] for the [SERVICE_DESCRIPTION] completed.

Invoice Details:
- Invoice ID: [INVOICE_ID]
- Amount: [AMOUNT]
- Due Date: [DUE_DATE]
- Services: [SERVICE_DESCRIPTION]

Payment Instructions:
Please remit payment within 30 days of the invoice date. You can pay via the methods outlined in the attached invoice.

If you have any questions regarding this invoice or need any clarification, please don't hesitate to contact me.

Thank you for your business!

Best regards,
[Your Name]
[Your Company]
[Your Contact Information]`
        },
        friendly: {
            subject: 'Invoice [INVOICE_ID] - Thanks for your business!',
            body: `Hi [Client Name]!

Hope you're doing well! I've attached invoice [INVOICE_ID] for the [SERVICE_DESCRIPTION] we completed for you.

Here's a quick summary:
• Invoice: [INVOICE_ID]
• Amount: [AMOUNT]
• Due: [DUE_DATE]

Payment is super easy - just use any of the methods in the attached invoice. As always, if you have any questions, just hit reply!

Thanks for being awesome to work with!

Cheers,
[Your Name]`
        },
        reminder: {
            subject: 'Friendly Reminder - Invoice [INVOICE_ID]',
            body: `Dear [Client Name],

I hope this email finds you well. This is a friendly reminder that invoice [INVOICE_ID] for [AMOUNT] was due on [DUE_DATE].

If you've already sent payment, please disregard this message. If not, I'd appreciate if you could process payment at your earliest convenience.

Invoice Details:
- Invoice ID: [INVOICE_ID]
- Amount: [AMOUNT]
- Original Due Date: [DUE_DATE]

If there are any issues or you need to discuss payment arrangements, please don't hesitate to reach out.

Thank you for your attention to this matter.

Best regards,
[Your Name]
[Your Company]`
        }
    };

    const template = templates[templateType];
    if (template) {
        $('#emailSubject').val(template.subject);
        $('#emailBody').val(template.body);
        updatePreview();
    }
}

function sendEmail() {
    // Mock send email functionality
    const recipients = [];
    $('.recipient-chip span').each(function() {
        recipients.push($(this).text());
    });
    
    if (recipients.length === 0) {
        alert('Please add at least one recipient.');
        return;
    }
    
    if (!$('#emailSubject').val().trim()) {
        alert('Please enter an email subject.');
        return;
    }
    
    if (!$('#emailBody').val().trim()) {
        alert('Please enter an email message.');
        return;
    }
    
    // Show sending animation
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = `
        <span class="flex items-center justify-center">
            <svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Sending...
        </span>
    `;
    button.disabled = true;
    
    // Simulate sending delay
    setTimeout(() => {
        button.innerHTML = `
            <span class="flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Email Sent!
            </span>
        `;
        
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
            alert(`Email sent successfully to: ${recipients.join(', ')}`);
        }, 2000);
    }, 1500);
}
</script>
@endsection