<?php

namespace Database\Seeders;

use App\Models\ISP;
use App\Models\Resource;
use App\Models\ResourceHistory;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        $gmail = ISP::where('name', 'LIKE', '%Gmail%')->first();
        $outlook = ISP::where('name', 'LIKE', '%Outlook%')->first();
        $yahoo = ISP::where('name', 'LIKE', '%Yahoo Mail%')->first();
        $orange = ISP::where('name', 'LIKE', '%Orange%')->first();
        $gmx = ISP::where('name', 'LIKE', '%GMX%')->first();

        $resources = [
            // Gmail Headers
            [
                'isp_id' => $gmail->id ?? 1,
                'type' => 'header',
                'title' => 'Gmail High-Inbox Warmup Header',
                'content' => "From: {Support|Customer Care|Helpdesk} <support@domain.com>\nReply-To: reply@domain.com\nList-Unsubscribe: <https://domain.com/unsub?id=##USER_ID##>, <mailto:unsub@domain.com?subject=unsubscribe>\nList-Unsubscribe-Post: List-Unsubscribe=One-Click\nX-Entity-Ref-ID: ##RANDOM_HASH##\nX-Mailer: CustomMailer/v4.2",
                'tags' => 'warmup, inbox, dkim, gmail',
                'version' => 2,
                'is_active' => true,
            ],
            // Gmail Body
            [
                'isp_id' => $gmail->id ?? 1,
                'type' => 'body',
                'title' => 'Transactional Welcome Spintax Template',
                'content' => "Hi {##FIRST_NAME##|Valued Customer|Friend},\n\n{Thank you for joining|We are excited to welcome you to} our platform! {Your account is ready to use|You can now access all features immediately}.\n\n{Click here to get started|Tap below to complete your profile}:\nhttps://example.com/activate?token=##TOKEN##\n\n{Best regards|Warm regards|Sincerely},\nThe Deliverability Team",
                'tags' => 'spintax, welcome, transactional, inbox',
                'version' => 1,
                'is_active' => true,
            ],
            // Gmail Return Path
            [
                'isp_id' => $gmail->id ?? 1,
                'type' => 'return_path',
                'title' => 'VERP Bounce Handler Address',
                'content' => "bounce-user-##USER_ID##-isp-gmail@bounces.domain.com",
                'tags' => 'bounce, verp, return-path',
                'version' => 1,
                'is_active' => true,
            ],
            // Gmail Note
            [
                'isp_id' => $gmail->id ?? 1,
                'type' => 'note',
                'title' => 'Gmail Deliverability & Compliance Rulebook',
                'content' => "1. Must keep Spam Rate in Google Postmaster Tools below 0.10% (strict limit at 0.30%).\n2. Require 1-Click List-Unsubscribe header for marketing blasts.\n3. SPF and DKIM alignment strictly required; DMARC policy p=none minimum, p=reject recommended.",
                'tags' => 'postmaster, compliance, limits, guidance',
                'version' => 1,
                'is_active' => true,
            ],

            // Outlook Headers
            [
                'isp_id' => $outlook->id ?? 2,
                'type' => 'header',
                'title' => 'Outlook / Office 365 Standard Header',
                'content' => "From: {Notifications|Updates|Account Desk} <notify@domain.com>\nMessage-ID: <##RANDOM_HEX##.##TIMESTAMP##@domain.com>\nX-MS-Exchange-Organization-AuthAs: Anonymous\nX-Microsoft-Antispam-Message-Info: ##ENCODED_SIG##",
                'tags' => 'outlook, snds, microsoft, headers',
                'version' => 1,
                'is_active' => true,
            ],
            // Outlook Note
            [
                'isp_id' => $outlook->id ?? 2,
                'type' => 'note',
                'title' => 'Outlook SNDS & SmartScreen Operational Note',
                'content' => "Monitor IP status in SmartNetwork Data Services (SNDS). If IP turns RED, immediately reduce sending volume by 50% and pause inactive recipient lists. IP warmup step size should not exceed +25% daily increase.",
                'tags' => 'snds, smartscreen, ip-warmup',
                'version' => 1,
                'is_active' => true,
            ],

            // Yahoo Body
            [
                'isp_id' => $yahoo->id ?? 3,
                'type' => 'body',
                'title' => 'Yahoo Promotional Reactivation Body',
                'content' => "<p>Hello {##FIRST_NAME##|Valued Member},</p>\n<p>{We noticed you haven't logged in lately|It's been a while since your last visit}. {Here is an exclusive 20% discount offer|We have fresh updates waiting for you}!</p>\n<p><a href=\"https://domain.com/special\">{Claim Your Reward|Explore Updates}</a></p>",
                'tags' => 'yahoo, html, spintax, promo',
                'version' => 1,
                'is_active' => true,
            ],

            // Orange FR Header
            [
                'isp_id' => $orange->id ?? 7,
                'type' => 'header',
                'title' => 'Orange FR Domestic Sender Header',
                'content' => "From: Service Client <info@domain.fr>\nReply-To: support@domain.fr\nX-Abuse-Report-To: abuse@domain.fr\nContent-Type: text/plain; charset=UTF-8",
                'tags' => 'france, orange, europe, encoding',
                'version' => 1,
                'is_active' => true,
            ],

            // GMX DE Note
            [
                'isp_id' => $gmx->id ?? 9,
                'type' => 'note',
                'title' => 'GMX.de & Web.de Certified Senders Alliance (CSA)',
                'content' => "GMX & Web.de heavily favor senders listed on the Certified Senders Alliance whitelist. Ensure strict PTR record resolution (reverse DNS) matching the sending hostname.",
                'tags' => 'germany, csa, gmx, ptr',
                'version' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($resources as $resData) {
            $resource = Resource::create($resData);

            // Create initial history record
            ResourceHistory::create([
                'resource_id' => $resource->id,
                'version' => 1,
                'title' => $resource->title,
                'content' => $resource->content,
                'tags' => $resource->tags,
                'changed_by' => 'Initial Seeder',
                'created_at' => now()->subHours(rand(1, 48)),
            ]);

            // If version > 1, create extra history record
            if ($resource->version > 1) {
                ResourceHistory::create([
                    'resource_id' => $resource->id,
                    'version' => $resource->version,
                    'title' => $resource->title,
                    'content' => $resource->content,
                    'tags' => $resource->tags,
                    'changed_by' => 'Deliverability Admin',
                    'created_at' => now(),
                ]);
            }
        }
    }
}
