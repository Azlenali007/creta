<?php require_once __DIR__ . '/header.php'; ?>
<div class="max-w-xl mx-auto px-6 py-16">
    <h1 class="text-3xl font-bold mb-2">Customer Support</h1>
    <p class="text-sm text-slate-400 mb-6">Need assistance? Reach out to our 24/7 support team.</p>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
        <div>
            <label class="block text-sm text-slate-400 mb-1">Your Email</label>
            <input type="email" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-sm text-slate-400 mb-1">Message</label>
            <textarea class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white h-32" placeholder="Describe your issue or inquiry..."></textarea>
        </div>
        <button type="button" onclick="alert('Support ticket submitted successfully!');" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition">Submit Ticket</button>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
