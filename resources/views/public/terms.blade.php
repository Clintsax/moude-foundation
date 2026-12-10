@extends('layouts.app')

@section('title', 'Terms & Conditions — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Terms & Conditions',
    'subtitle' => 'The terms governing the use of this website.',
    'image' => 'images/gallery/photo-29.jpg',
])

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="space-y-10 text-ink-soft leading-relaxed" data-reveal="up">

            <div>
                <p class="text-sm font-semibold text-ink-soft/70 uppercase tracking-wider">Last updated: {{ now()->format('F Y') }}</p>
                <p class="mt-4">
                    Welcome to the website of {{ $site->get('site_name', 'Michael Onuigweude Foundation Inc.') }} ("the Foundation", "we", "us"). By using this website you accept these terms. The Foundation is a charitable nonprofit organization in formation; its legal registration in Georgia, United States is in progress, and its operational activities are focused on Nigeria and other African communities.
                </p>
            </div>

            @foreach([
                ['About This Website', [
                    'This website shares information about the Foundation\'s mission, programs, campaigns and humanitarian activities.',
                    'Content is provided in good faith for general information. Program descriptions include both current activities and planned initiatives, which are described as such.',
                ]],
                ['Donations and Pledges', [
                    'Donation features on this website currently operate as pledges — expressions of your intent to give. No online payment is collected through this website at this time.',
                    'Approved banking and payment arrangements will be published once formally established by the Foundation.',
                    'Nothing on this website constitutes tax advice. The Foundation does not represent that donations are tax-deductible in any jurisdiction unless and until the applicable recognitions have been obtained and communicated.',
                ]],
                ['Intellectual Property', [
                    'The Foundation\'s name, logo, photographs and written content on this website belong to the Foundation or are used with permission.',
                    'Photographs on this website depict real foundation activities and the real people we serve. They may not be copied, reproduced or used elsewhere without written permission.',
                ]],
                ['Acceptable Use', [
                    'You agree not to misuse this website, including attempting unauthorized access, submitting false or misleading information through our forms, or interfering with its operation.',
                    'Information you submit through our forms must be accurate and provided in good faith.',
                ]],
                ['External Links', [
                    'This website may link to third-party websites (such as social media platforms). We are not responsible for their content or their privacy practices.',
                ]],
                ['Limitation of Liability', [
                    'This website is provided "as is" without warranties of any kind. While we work hard to keep information accurate, we do not guarantee the website will be uninterrupted or error-free.',
                    'To the fullest extent permitted by law, the Foundation is not liable for damages arising from the use of this website.',
                ]],
                ['Changes to These Terms', [
                    'These terms may be updated as the foundation\'s legal registration is finalized and as the website evolves. Updates will be posted on this page.',
                ]],
                ['Contact', [
                    'Questions about these terms? Reach us through the contact page.',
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
                <p>These terms are provided in good faith as the foundation completes its legal registration. They will be reviewed and finalized with qualified counsel before formal publication of the foundation's governing documents.</p>
            </div>
        </div>
    </div>
</section>

@endsection
