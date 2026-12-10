<?php

namespace Database\Seeders;

use App\Models\Cause;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\HeroSlide;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@moudefoundation.org'],
            ['name' => 'Foundation Admin', 'password' => Hash::make('MoudeAdmin2026!')]
        );

        $settings = [
            'site_name' => 'Michael Onuigweude Foundation Inc.',
            'site_tagline' => 'Changing Lives. Restoring Hope. Building a Better Future.',
            'contact_email' => 'info@moudefoundation.org',
            'contact_phone' => '+234 000 000 0000',
            'contact_address' => 'Enugu, Nigeria',
            'social_facebook' => '#',
            'social_instagram' => '#',
            'social_linkedin' => '#',
            'office_nigeria' => 'Lagos, Nigeria (operational office)',
            'office_us' => 'Georgia, United States (legal registration in progress)',
            'stat_people_supported' => '1200',
            'stat_students_assisted' => '350',
            'stat_healthcare_beneficiaries' => '200',
            'stat_families_reached' => '450',
            'stat_communities_served' => '12',
            'social_youtube' => '#',
            'bank_name' => 'Your Bank Name',
            'bank_account_name' => 'Michael Onuigweude Foundation Inc.',
            'bank_account_number' => '0000000000',
            'bank_currency' => 'NGN',
            'donate_intro' => 'Your generosity can change a life — every contribution has the potential to make a meaningful difference.',
            'notify_email' => 'info@moudefoundation.org',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        HeroSlide::truncate();
        HeroSlide::insert([
            [
                'image' => 'images/gallery/photo-01.jpg',
                'eyebrow' => 'For the Love of Humanity',
                'heading' => 'Changing Lives. Restoring Hope.',
                'heading_accent' => 'Building a Better Future.',
                'subtext' => 'We believe every human being deserves an opportunity to live a healthy, dignified and meaningful life — regardless of background or financial circumstance.',
                'primary_label' => 'Support Our Mission',
                'primary_url' => '/donate',
                'secondary_label' => 'Our Programs',
                'secondary_url' => '/programs',
                'sort_order' => 1,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'images/gallery/photo-19.jpg',
                'eyebrow' => 'Feeding Program',
                'heading' => 'No Child Should Ever',
                'heading_accent' => 'Go to Bed Hungry',
                'subtext' => 'Through our community feeding outreaches, hundreds of children, widows and families receive warm meals and welfare packages with dignity and love.',
                'primary_label' => 'Feed a Child',
                'primary_url' => '/donate',
                'secondary_label' => 'Get Involved',
                'secondary_url' => '/get-involved',
                'sort_order' => 2,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image' => 'images/gallery/photo-02.jpg',
                'eyebrow' => 'Education Support',
                'heading' => 'Empowering Children',
                'heading_accent' => 'for the Future',
                'subtext' => 'A backpack is more than a bag — it is a child\'s confidence walking into a classroom. We equip pupils with the school essentials they need to learn and dream.',
                'primary_label' => 'Sponsor a Child',
                'primary_url' => '/donate',
                'secondary_label' => 'Our Programs',
                'secondary_url' => '/programs',
                'sort_order' => 3,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Cause::truncate();
        Cause::insert([
            [
                'title' => 'Child Hunger Relief',
                'slug' => 'child-hunger-relief',
                'excerpt' => 'Warm meals and nutrition for vulnerable children in our communities.',
                'description' => "Hunger steals childhood. When a child is hungry, they cannot learn, play, or grow.\n\nOur feeding outreaches bring warm, nutritious meals directly to the children who need them most — served with dignity, joy, and love. Every plate we serve is a promise: you are seen, you are loved, you matter.\n\nYour support helps us reach more children, more often, in more communities.",
                'image' => 'images/gallery/photo-15.jpg',
                'goal_amount' => 5000000,
                'raised_amount' => 1250000,
                'category' => 'feeding',
                'featured' => true,
                'active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Back to School Support',
                'slug' => 'back-to-school-support',
                'excerpt' => 'Backpacks and school essentials that send children to class with confidence.',
                'description' => "Education is the ladder out of poverty — but many children in our communities climb it barefoot.\n\nOur Back to School program equips pupils with quality backpacks, writing materials, and the confidence to walk into their classrooms proud and ready to learn. For the love of humanity, we let love lead — one backpack, one child, one future at a time.\n\nHelp us put the tools of learning into the hands of every child.",
                'image' => 'images/gallery/photo-02.jpg',
                'goal_amount' => 3000000,
                'raised_amount' => 900000,
                'category' => 'education',
                'featured' => true,
                'active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Welfare for Widows & Families',
                'slug' => 'welfare-for-widows-families',
                'excerpt' => 'Welfare packages and care for widows and struggling families.',
                'description' => "Behind every strong community are families holding on — widows carrying households alone, parents doing their best with too little.\n\nOur welfare outreach delivers essential packages to widows and families: food staples, household necessities, and the reassurance that their community has not forgotten them.\n\nStand with us as we lift the weight off the shoulders of those who carry the most.",
                'image' => 'images/gallery/photo-49.jpg',
                'goal_amount' => 4000000,
                'raised_amount' => 600000,
                'category' => 'outreach',
                'featured' => true,
                'active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Event::truncate();
        Event::insert([
            [
                'title' => 'December Feeding & Welfare Outreach',
                'slug' => 'december-feeding-welfare-outreach',
                'event_date' => '2026-12-06',
                'location' => 'Enugu, Nigeria',
                'excerpt' => 'Hundreds of children, widows and families received warm meals and welfare packages at our December community outreach.',
                'description' => "Our December outreach brought together hundreds of children, widows, and families for a day of warmth, dignity, and joy.\n\nVolunteers served hot meals to hundreds of children, distributed welfare packages to widows and families, and spent the day laughing, playing, and sharing with the community.\n\nThis is what love looks like when it leads.",
                'image' => 'images/gallery/photo-44.jpg',
                'status' => 'past',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Back to School Backpack Distribution',
                'slug' => 'back-to-school-backpack-distribution',
                'event_date' => '2026-12-06',
                'location' => 'Enugu, Nigeria',
                'excerpt' => 'Pupils received brand-new backpacks and school essentials — walking into their classrooms with pride and big smiles.',
                'description' => "There is nothing quite like the smile of a child holding their very own brand-new backpack.\n\nAt our Back to School distribution, pupils received quality backpacks and school essentials, each one carrying our promise: for the love of humanity, let love lead.\n\nThe joy on their faces is why we do what we do.",
                'image' => 'images/gallery/photo-01.jpg',
                'status' => 'past',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'New Year Community Outreach 2027',
                'slug' => 'new-year-community-outreach-2027',
                'event_date' => '2027-01-10',
                'location' => 'Enugu, Nigeria',
                'excerpt' => 'Join us as we begin the new year feeding children, supporting widows, and equipping pupils for a new school term.',
                'description' => "We are starting 2027 the way we mean to continue: with love in action.\n\nOur New Year Community Outreach will combine our feeding program, welfare packages for widows and families, and school support for pupils returning to class.\n\nVolunteers and partners are welcome — reach out to join us.",
                'image' => 'images/gallery/photo-34.jpg',
                'status' => 'upcoming',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        GalleryPhoto::truncate();
        $photos = [
            ['photo-01.jpg', 'education', 'Pure joy — pupils celebrating their new backpacks'],
            ['photo-02.jpg', 'education', 'For the love of humanity — brand-new backpacks'],
            ['photo-03.jpg', 'education', 'Ready for school, ready to dream'],
            ['photo-04.jpg', 'education', 'Celebrating our back-to-school distribution'],
            ['photo-05.jpg', 'education', 'Big smiles at the backpack distribution'],
            ['photo-06.jpg', 'education', 'Her smile says everything'],
            ['photo-07.jpg', 'education', 'Confidence walking into the classroom'],
            ['photo-08.jpg', 'feeding', 'Children at our community feeding outreach'],
            ['photo-09.jpg', 'feeding', 'Every child deserves a warm meal'],
            ['photo-10.jpg', 'outreach', 'Welfare packages for children, widows and families'],
            ['photo-11.jpg', 'outreach', 'Lining up with patience and hope'],
            ['photo-12.jpg', 'outreach', 'Waiting their turn at the outreach'],
            ['photo-13.jpg', 'outreach', 'The youngest members of our community'],
            ['photo-14.jpg', 'feeding', 'Carrying love home — food packages for families'],
            ['photo-15.jpg', 'feeding', 'A warm meal, a full belly, a happy heart'],
            ['photo-16.jpg', 'feeding', 'Our volunteers organizing the feeding line'],
            ['photo-17.jpg', 'feeding', 'Serving with dignity and love'],
            ['photo-18.jpg', 'feeding', 'Sharing a meal together'],
            ['photo-19.jpg', 'feeding', 'Hundreds fed at our December outreach'],
            ['photo-20.jpg', 'feeding', 'No child leaves hungry'],
            ['photo-21.jpg', 'feeding', 'Community feeding day in full swing'],
            ['photo-22.jpg', 'outreach', 'Pure joy — children waving at the outreach'],
            ['photo-23.jpg', 'education', 'New backpacks, new confidence'],
            ['photo-24.jpg', 'education', 'Sisters ready for school'],
            ['photo-25.jpg', 'outreach', 'Celebrating together at the distribution'],
            ['photo-26.jpg', 'education', 'Lined up and proud of their new backpacks'],
            ['photo-27.jpg', 'outreach', 'Hands up for a brighter future'],
            ['photo-28.jpg', 'outreach', 'The joy of being remembered'],
            ['photo-29.jpg', 'outreach', 'Choosing new clothes with dignity'],
            ['photo-30.jpg', 'outreach', 'A new dress and a big smile'],
            ['photo-31.jpg', 'outreach', 'Clothing distribution day'],
            ['photo-32.jpg', 'outreach', 'Waiting patiently in line'],
            ['photo-33.jpg', 'outreach', 'Bright eyes, bright futures'],
            ['photo-34.jpg', 'outreach', 'The whole community came out'],
            ['photo-35.jpg', 'outreach', 'Dressed up for a special day'],
            ['photo-36.jpg', 'feeding', 'A warm meal shared with friends'],
            ['photo-37.jpg', 'outreach', 'The line stretched around the building'],
            ['photo-38.jpg', 'feeding', 'Eating together at the feeding program'],
            ['photo-39.jpg', 'outreach', 'A full courtyard at the outreach'],
            ['photo-40.jpg', 'feeding', 'Meal time in the courtyard'],
            ['photo-41.jpg', 'feeding', 'Every plate matters'],
            ['photo-42.jpg', 'outreach', 'Queued up for the distribution'],
            ['photo-43.jpg', 'welfare', 'Widows gathered for the welfare outreach'],
            ['photo-44.jpg', 'welfare', 'Rice distribution to families in need'],
            ['photo-45.jpg', 'welfare', 'Supporting women with essential supplies'],
            ['photo-46.jpg', 'welfare', 'Heading home with dignity and support'],
            ['photo-47.jpg', 'welfare', 'Community of women at the empowerment gathering'],
            ['photo-48.jpg', 'welfare', 'Women at the welfare distribution'],
            ['photo-49.jpg', 'welfare', 'Rice bags for widows and struggling families'],
            ['photo-50.jpg', 'welfare', 'The foundation team at the welfare distribution'],
        ];

        foreach ($photos as $i => [$file, $category, $caption]) {
            GalleryPhoto::create([
                'image' => 'images/gallery/' . $file,
                'category' => $category,
                'caption' => $caption,
                'sort_order' => $i + 1,
                'active' => true,
            ]);
        }
    }
}
