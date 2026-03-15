<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'about-us'],
            [
                // ===== Basic =====
                'title_en' => 'About MKG',
                'title_ar' => 'عن إم كي جي',

                // واتساب الشركة (عدّله للرقم الصح فورمات دولي)
                'whatsapp_number' => '+971564649111',

                // لو عندك ملفات PDF حقيقية، ارفعها وحط المسار
                'whatsapp_pdf_1' => 'pages/whatsapp-pdfs/mkg-profile-en.pdf',
                'whatsapp_pdf_1_label_en' => 'Download Company Profile',
                'whatsapp_pdf_1_label_ar' => 'تحميل بروفايل الشركة',

                'whatsapp_pdf_2' => 'pages/whatsapp-pdfs/mkg-catalog-en.pdf',
                'whatsapp_pdf_2_label_en' => 'Download Product Catalog',
                'whatsapp_pdf_2_label_ar' => 'تحميل كتالوج المنتجات',

                // ===== Hero =====
                'hero_heading_en' => 'MKG Tractors, Machinery & Spare Parts',
                'hero_heading_ar' => 'إم كي جي للجرارات والمعدات وقطع الغيار',

                'hero_intro_en' => "MKG is based in Dubai with operations and partners across the Middle East.\nWe focus on supplying reliable tractors, machinery and genuine spare parts with technical support.",
                'hero_intro_ar' => "تقع إم كي جي في دبي ولها عمليات وشركاء في مختلف دول الشرق الأوسط.\nنركّز على توفير جرارات ومعدات موثوقة وقطع غيار أصلية مع دعم فني متكامل.",

                'hero_image' => 'pages/hero-mkg.jpg',

                // ===== About Us =====
                'about_block_en' => "MKG supplies tractors, agricultural and industrial machinery, and spare parts for fleets, farms and factories across the region.\nThrough selected OEM partners and a strong regional network, we deliver high‑availability parts and practical technical support that keep equipment running.\nOur team combines field experience with a customer‑first mindset to recommend the right solution for every operation.",
                'about_block_ar' => "تقوم إم كي جي بتوريد الجرارات، والمعدات الزراعية والصناعية، وقطع الغيار لأساطيل المعدات والمزارع والمصانع في مختلف دول المنطقة.\nمن خلال شراكات مع مصنّعين معتمدين وشبكة توزيع قوية، نضمن توافر القطع والدعم الفني العملي لضمان استمرار عمل المعدات بدون توقف.\nيجمع فريقنا بين الخبرة الميدانية والتركيز على خدمة العميل لاختيار الحل الأنسب لكل نشاط.",

                'about_image' => 'pages/about-mkg.jpg',

                // ===== Vision & Values =====
                'vision_en' => "To position MKG as a trusted regional partner for tractors, machinery and spare parts with reliable after‑sales support.",
                'vision_ar' => "أن تصبح إم كي جي الشريك الإقليمي الموثوق للجرارات والمعدات وقطع الغيار مع دعم ما بعد البيع الموثوق.",

                'mission_en' => "We support our customers’ operations by supplying reliable equipment and genuine parts, backed by responsive technical support and clear communication.",
                'mission_ar' => "ندعم أعمال عملائنا من خلال توفير معدات موثوقة وقطع غيار أصلية، مع دعم فني سريع وتواصل واضح.",

                // ===== Service & Support =====
                'service_intro_block_en' => "MKG helps customers plan, select and support tractors and machinery with a focus on uptime and total cost of ownership.",
                'service_intro_block_ar' => "تساعد إم كي جي العملاء في التخطيط لاختيار الجرارات والمعدات ودعمها مع التركيز على تقليل التوقف وتكاليف التشغيل الكلية.",

                'service_overview_image' => 'pages/service/service-overview-mkg.jpg',

                'service_types_block_en' => "Our services include product selection support, parts cross‑matching, sourcing and logistics coordination, and after‑sales follow‑up.",
                'service_types_block_ar' => "تشمل خدماتنا المساعدة في اختيار المنتجات، ومطابقة قطع الغيار، وتوريدها وإدارة الشحن، والمتابعة بعد البيع.",

                'service_advantages_block_en' => "Customers benefit from our regional presence, technical know‑how and direct WhatsApp support line.",
                'service_advantages_block_ar' => "يستفيد عملاؤنا من انتشارنا الإقليمي وخبرتنا الفنية وخط دعم الواتساب المباشر.",

                // ممكن تسيب حقل الضمان فاضي أو نص بسيط
                'warranty_terms_block_en' => null,
                'warranty_terms_block_ar' => null,

                // ===== نحذف/نفرّغ أشياء مش محتاجينها حالياً =====
                'partners_intro_en' => null,
                'partners_intro_ar' => null,
                'manufacturing_block_en' => null,
                'manufacturing_block_ar' => null,
                'manufacturing_image' => null,
                'investment_block_en' => null,
                'investment_block_ar' => null,
                'investment_image' => null,
                'board_message_en' => null,
                'board_message_ar' => null,
                'board_image' => null,
            ]
        );

        // لو أنت مش هتستخدم partners / values في الواجهة دلوقتي ممكن تسيبهم فاضين:
        Page::where('slug', 'about-us')->update([
            'partners' => null,
            'values'   => null,
        ]);
    }
}
