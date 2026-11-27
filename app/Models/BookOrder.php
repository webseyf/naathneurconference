<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookOrder extends Model
{
    protected $fillable = [
        'order_reference',
        'book_slug',
        'book_title',
        'customer_name',
        'customer_email',
        'phone_number',
        'whatsapp_number',
        'shipping_address',
        'city',
        'country',
        'quantity',
        'currency',
        'total_price',
        'payment_method',
        'transaction_reference',
        'receipt_path',
        'status',
        'admin_notes',
    ];

    /**
     * Statically defined official publications in the library.
     * There are exactly two official books.
     */
    public static function getOfficialBooks(): array
    {
        return [
            'queen-of-kings-edition-2' => [
                'slug' => 'queen-of-kings-edition-2',
                'title' => 'QUEEN OF KINGS',
                'edition' => 'Empress Nyajesus Nyayecu Elect of God – Edition 2',
                'subtitle' => 'Davidic Solomonic Dynasty',
                'author' => 'Dr. Rebecca Nyajesus Nyayecu Duen Elect of God',
                'cover_image' => 'images/books/queen-of-kings-edition-2.jpg',
                'price_usd' => 100,
                'price_etb' => 18500,
                'price_formatted' => '$100 USD / 18,500 ETB',
                'short_description' => 'A definitive institutional and theological treatise exploring the Davidic-Solomonic lineage, royal governance, ancestral covenants, and the spiritual foundation of African sovereignty.',
                'full_description' => "In this landmark Second Edition, Empress Nyajesus Nyayecu presents the sacred genealogical chronicle and divine covenant connecting the throne of David and Solomon to the ancient Nilotic African monarchies.\n\nThe volume meticulously documents the spiritual mandate, dynastic governance protocols, ancestral heritage of the Naath Nuer people, and the divine covenants linking ancient Canaan, the Nile Valley, and contemporary sovereign leadership.\n\nPublished under the distinguished institutional authority of the Naath Nuer Leadership Global Assembly, this masterwork stands as an authoritative reference for delegates, historians, scholars, and community leaders worldwide.",
                'chapters' => [
                    'Part I: The Solomonic Covenant & Divine Dynastic Lineage',
                    'Part II: Ancient Nilotic Thrones & The AfroAsio Monarchy',
                    'Part III: Royal Protocols, Traditional Spiritual Authority & Justice',
                    'Part IV: The Assembly General Conference & Sovereign Mandate',
                    'Part V: Covenantal Unity and Eternal Destiny for Greater Africa'
                ],
                'specs' => [
                    'Format' => 'Hardcover Library Edition & Archival Binding',
                    'Publisher' => 'Naath Nuer Leadership Global Assembly Press',
                    'Language' => 'English',
                    'Place of Publication' => 'Addis Ababa, Ethiopia',
                    'Official Rate' => '$100 USD / 18,500 ETB'
                ]
            ],
            'queen-of-kings-canaan-wakanda' => [
                'slug' => 'queen-of-kings-canaan-wakanda',
                'title' => 'QUEEN OF KINGS',
                'edition' => 'Kingdom of Canaan United Afro States Southern Sudan Wakanda',
                'subtitle' => 'Hebrew Israelites True Biblical History Origin',
                'author' => 'Dr. Rebecca Nyajesus Nyayecu Duen Elect of God',
                'lineage' => 'Nyajesus Rebecca Duen 108 Tunebunysang Menelik IV',
                'cover_image' => 'images/books/queen-of-kings-canaan-wakanda.png',
                'price_usd' => 100,
                'price_etb' => 18500,
                'price_formatted' => '$100 USD / 18,500 ETB',
                'short_description' => 'Embark on a royal journey with Empress Nyajesus Nyayecu, chosen by the divine as the Elect of God to reign over the Kingdom of Canaan and the United Afro States, including Southern Sudan and Wakanda. Hebrew Israelites True Biblical History Origin.',
                'full_description' => "Behold her majestic rule and the splendor of her empire, where tradition meets modernity in a harmonious blend of peace and grace.\n\nThis authoritative publication illuminates the true biblical and historical origins of the Hebrew Israelites across Egypt, Sudan, Ethiopia, and the Kingdom of Canaan. It brings to light centuries of ancestral chronicles, sacred lineage inscriptions, and the AfroAsio Monarchy of the Davidic Solomonic Dynasty.\n\nBearing the historic sovereign inscription of Nyajesus Rebecca Duen 108 Tunebunysang Menelik IV, this book provides essential historical grounding for the Naath Nuer community and the global African diaspora seeking understanding of their biblical antiquity and spiritual heritage.",
                'chapters' => [
                    'Chapter 1: The Kingdom of Canaan & United Afro States Heritage',
                    'Chapter 2: Hebrew Israelites: True Biblical & Historical Genesis',
                    'Chapter 3: The Menelik IV Inscription & Dynastic Continuity',
                    'Chapter 4: Southern Sudan, the Great Poow River & Sacred Migration',
                    'Chapter 5: Wakanda Metaphor & Modern African Institutional Sovereignty'
                ],
                'specs' => [
                    'Format' => 'Full Royal Illustrated Hardbound Edition',
                    'Publisher' => 'Naath Nuer Leadership Global Assembly Press',
                    'Language' => 'English',
                    'Place of Publication' => 'Addis Ababa, Ethiopia',
                    'Official Rate' => '$100 USD / 18,500 ETB'
                ]
            ]
        ];
    }

    /**
     * Find a book by slug.
     */
    public static function findBook(string $slug): ?array
    {
        $books = self::getOfficialBooks();
        return $books[$slug] ?? null;
    }

    /**
     * Generate unique reference number.
     */
    public static function generateOrderReference(): string
    {
        $year = date('Y');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        return "BK-{$year}-{$random}";
    }

    /**
     * Human-friendly payment method label.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cbe_birr' => 'Commercial Bank of Ethiopia (Birr: 1000221130905)',
            'cbe_usd' => 'Commercial Bank of Ethiopia (USD: 1000811061631)',
            'telebirr' => 'Telebirr Transfer (+251 956 364 099)',
            'international_wire' => 'International Bank Wire (USD)',
            'cash_pickup' => 'Secretariat / Conference On-Site Payment',
            default => ucfirst(str_replace('_', ' ', $this->payment_method))
        };
    }

    /**
     * Status badge styling.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Payment Confirmed' => 'bg-blue-100 text-blue-900 border-blue-300',
            'Completed' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            'Rejected' => 'bg-red-100 text-red-900 border-red-300',
            default => 'bg-amber-100 text-amber-900 border-amber-300' // Pending Verification
        };
    }
}
