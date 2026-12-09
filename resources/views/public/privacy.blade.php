@extends('layouts.app')

@section('title', 'Privacy Policy — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Privacy Policy',
    'subtitle' => 'How we collect, use and protect the information you share with us.',
    'image' => 'images/gallery/photo-02.jpg',
])

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="space-y-10 text-ink-soft leading-relaxed" data-reveal="up">

            <div>
                <p class="text-sm font-semibold text-ink-soft/70 uppercase tracking-wider">Last updated: {{ now()->format('F Y') }}</p>
                <p class="mt-4">
                    {{ $site->get('site_name', 'Michael Onuigweude Foundation Inc.') }} ("the Foundation", "we", "us") respects your privacy. This policy explains what information we collect through this website, how we use it, and the choices you have. The Foundation is a charitable nonprofit organization in formation, with legal registration in progress in Georgia, United States, and operational activities in Nigeria.
                </p>
            </div>

            @foreach([
                ['Information We Collect', [
                    'Contact and inquiry forms: when you write to us or register an interest in volunteering or partnership, we collect your name, email address, phone number and country (where provided), plus the content of your message.',
                    'Donation pledges: when you register a pledge, we collect your name, email address, phone number, pledge amount and any message you include. Pledges are expressions of intent — no payment card or banking details are collected through this website.',
                    'Newsletter subscription: your email address only.',
                    'Technical data: standard web-server logs (such as IP address and browser type) that are typical of any hosted website.',
                ]],
                ['How We Use Your Information', [
                    'To respond to your messages, volunteer registrations and partnership inquiries.',
                    'To follow up on donation pledges and share approved giving arrangements with you.',
                    'To send occasional foundation updates to newsletter subscribers (you may unsubscribe at any time).',
                    'To improve our programs, campaigns and this website.',
                ]],
                ['What We Never Do', [
                    'We never sell, rent or trade your personal information to third parties.',
                    'We never collect payment card details through this website.',
                    'We never publish donor or pledge information publicly without explicit consent.',
                ]],
                ['Data Storage and Security', [
                    'Information you submit is stored in our secured website database, accessible only to authorized foundation administrators.',
                    'We apply reasonable technical and organizational measures to protect your information against unauthorized access, loss or misuse.',
                    'We retain personal information only for as long as it is needed for the purposes described above.',
                ]],
                ['Your Rights', [
                    'You may request a copy of the personal information we hold about you.',
                    'You may ask us to correct or delete your information at any time.',
                    'You may unsubscribe from newsletter emails at any time by contacting us.',
                    'To exercise any of these rights, contact us through our contact page.',
                ]],
                ['Changes to This Policy', [
                    'This policy may be updated as the foundation grows and as its legal registration is finalized. Material changes will be posted on this page with an updated revision date.',
                ]],
                ['Contact', [
                    'Questions about this policy or your information? Reach us through the contact page and we will respond personally.',
                ]],
            ] as [$heading, $paras])
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-ink mb-4">{{ $heading }}</h2>
                    <ul class="space-y-3">
                        @foreach($paras as $para)
                            <li class="flex items-start gap-3">
                                <span class="mt-2 w-1.5 h-1.5 shrink-0 rounded-full bg-brand"></span>
                                <span>{{ $para }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div class="bg-cream rounded-2xl p-6 text-sm">
                <p class="font-bold text-ink mb-1">A note on this document</p>
                <p>This policy is provided in good faith as the foundation completes its legal registration. It will be reviewed and finalized with qualified counsel before formal publication of the foundation's governing documents.</p>
            </div>
        </div>
    </div>
</section>

@endsection
