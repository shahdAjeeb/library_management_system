<?php

namespace Database\Seeders;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $stories    = Category::firstOrCreate(['name' => 'قصص']);
        $novels     = Category::firstOrCreate(['name' => 'روايات']);
        $drama      = Category::firstOrCreate(['name' => 'مسرح']);
        $mystery    = Category::firstOrCreate(['name' => 'غموض']);
        $philosophy = Category::firstOrCreate(['name' => 'فلسفة']);
        $psychology = Category::firstOrCreate(['name' => 'علم نفس']);

       
        $books = [
           
            [
                'name'         => 'رسائل إلى ميلينا',
                'author'       => 'فرانز كافكا',
                'freeQuantity' => 1,
                'price'        => 14.00,
                'description'  => 'مجموعة رسائل أدبية وعاطفية كتبها كافكا إلى ميلينا يسينسكا',
                'category_id'  => $stories->id,
            ],
            [
                'name'         => 'القلعة',
                'author'       => 'فرانز كافكا',
                'freeQuantity' => 2,
                'price'        => 16.00,
                'description'  => 'رواية وجودية عن صراع الإنسان مع البيروقراطية والسلطة الغامضة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'روميو وجولييت',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 3,
                'price'        => 12.00,
                'description'  => 'مسرحية تراجيدية شهيرة عن قصة حب مأساوية',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'شعب يوليو',
                'author'       => 'نادين جورديمر',
                'freeQuantity' => 3,
                'price'        => 13.50,
                'description'  => 'رواية تتناول الصراع العرقي والتحولات الاجتماعية في جنوب أفريقيا',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'شيفرة دافينشي',
                'author'       => 'دان براون',
                'freeQuantity' => 7,
                'price'        => 19.00,
                'description'  => 'رواية تشويق وغموض حول ألغاز تاريخية ورموز فنية',
                'category_id'  => $mystery->id,
            ],
            [
                'name'         => 'صحراء الحب',
                'author'       => 'فرانسوا مورياك',
                'freeQuantity' => 4,
                'price'        => 13.00,
                'description'  => 'رواية نفسية تتناول العلاقات العائلية والحب غير المتبادل',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'ضجة فارغة',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 5,
                'price'        => 11.50,
                'description'  => 'مسرحية كوميدية حول سوء الفهم والمكائد العاطفية',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'عزاءات الفلسفة',
                'author'       => 'آلان دو بوتون',
                'freeQuantity' => 6,
                'price'        => 17.50,
                'description'  => 'كتاب يربط أفكار كبار الفلاسفة بمشاكل الحياة اليومية',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'عشاء القتلة',
                'author'       => 'أغاثا كريستي',
                'freeQuantity' => 5,
                'price'        => 14.50,
                'description'  => 'رواية بوليسية مليئة بالغموض والتحقيق في جريمة غامضة',
                'category_id'  => $mystery->id,



            ],             
            [
                'name'         => 'على مرتفعات اليأس',
                'author'       => 'إميل سيوران',
                'freeQuantity' => 4,
                'price'        => 15.00,
                'description'  => 'تأملات فلسفية عميقة حول الوجود والأرق والمعاناة',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'عودة الإنسان',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 4,
                'price'        => 14.00,
                'description'  => 'عمل أدبي نفسي يستكشف أعماق النفس البشرية',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'غسق الأفكار',
                'author'       => 'إميل سيوران',
                'freeQuantity' => 3,
                'price'        => 14.50,
                'description'  => 'شذرات فلسفية نقدية حول الحياة والفكر الإنساني',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'فينوس وأدونيس',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 3,
                'price'        => 11.00,
                'description'  => 'قصيدة درامية كلاسيكية مستوحاة من الأساطير القديمة',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'كتاب المنطق',
                'author'       => 'أرسطو',
                'freeQuantity' => 4,
                'price'        => 18.00,
                'description'  => 'عمل فلسفي تأسيسي في قواعد التفكير والمنطق الصوري',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'كيف تصنع مريضاً نفسياً',
                'author'       => 'ضاد',
                'freeQuantity' => 5,
                'price'        => 13.00,
                'description'  => 'كتاب يناقش العوامل التربوية والاجتماعية المؤثرة على الصحة النفسية',
                'category_id'  => $psychology->id,
            ],
            [
                'name'         => 'كيف تقع في الحب',
                'author'       => 'سيسيليا أهيرن',
                'freeQuantity' => 5,
                'price'        => 14.50,
                'description'  => 'رواية رومانسية إنسانية حول الأمل والفرص الثانية في الحياة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'لأني أحبك',
                'author'       => 'غيوم ميسو',
                'freeQuantity' => 6,
                'price'        => 16.00,
                'description'  => 'رواية مشوقة تمزج بين الغموض والمشاعر الإنسانية',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'ما بعد الطبيعة',
                'author'       => 'أرسطو',
                'freeQuantity' => 4,
                'price'        => 19.50,
                'description'  => 'أحد أهم الكتب الفلسفية في الميتافيزيقا والوجود',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'ما بعد اللامنتمي',
                'author'       => 'كولن ويلسون',
                'freeQuantity' => 4,
                'price'        => 17.00,
                'description'  => 'دراسة فلسفية ونقدية تستكمل أفكار كتاب اللامنتمي',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'ما وراء الخير والشر',
                'author'       => 'فريدريش نيتشه',
                'freeQuantity' => 5,
                'price'        => 16.50,
                'description'  => 'نقد فلسفي عميق للأخلاق التقليدية والفلسفة الحديثة',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'مأساة كيرولانس',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 3,
                'price'        => 12.00,
                'description'  => 'مسرحية تراجيدية سياسية تدور أحداثها في روما القديمة',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'متشرداً في باريس ولندن',
                'author'       => 'جورج أورويل',
                'freeQuantity' => 5,
                'price'        => 14.00,
                'description'  => 'مذكرات أدبية توثق تجربة الفقر والتشرد في عاصمتين أوروبيتين',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'مذكرات قبو',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 6,
                'price'        => 13.50,
                'description'  => 'رواية فلسفية ونفسية تُعد من أوائل الأعمال الوجودية',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'مزرعة الحيوان',
                'author'       => 'جورج أورويل',
                'freeQuantity' => 8,
                'price'        => 12.50,
                'description'  => 'رواية رمزية ساخرة تنتقد الأنظمة الشمولية والاستبداد',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'مستوطنة العقاب',
                'author'       => 'فرانز كافكا',
                'freeQuantity' => 4,
                'price'        => 11.50,
                'description'  => 'قصة طويلة رمزية حول العدالة والعقاب والسلطة',
                'category_id'  => $stories->id,
            ],
            [
                'name'         => 'مكبث',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 6,
                'price'        => 12.00,
                'description'  => 'مسرحية تراجيدية شهيرة حول الطموح المفرط والسلطة والذنب',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'ملائكة وشياطين',
                'author'       => 'دان براون',
                'freeQuantity' => 6,
                'price'        => 18.50,
                'description'  => 'رواية إثارة وغموض تجمع بين العلم والتاريخ والألغاز',
                'category_id'  => $mystery->id,
            ],
            [
                'name'         => 'مئة عام من العزلة',
                'author'       => 'غابرييل غارسيا ماركيز',
                'freeQuantity' => 7,
                'price'        => 20.00,
                'description'  => 'رواية واقعية سحرية تروي تاريخ عائلة بوينديا عبر أجيال',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'هاملت',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 6,
                'price'        => 12.50,
                'description'  => 'مسرحية تراجيدية خالدة حول الانتقام والشك والوجود',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'هدنة لالتقاط الأنفاس',
                'author'       => 'جورج أورويل',
                'freeQuantity' => 4,
                'price'        => 14.00,
                'description'  => 'رواية تتناول الحنين للماضي والقلق من الحرب الحديثة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'هذا هو الإنسان',
                'author'       => 'فريدريش نيتشه',
                'freeQuantity' => 4,
                'price'        => 15.00,
                'description'  => 'سيرة ذاتية فكرية يستعرض فيها نيتشه فلسفته وأعماله',
                'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'هنري السادس',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 3,
                'price'        => 13.00,
                'description'  => 'مسرحية تاريخية تتناول الصراعات السياسية في إنجلترا',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'وبعد',
                'author'       => 'غيوم ميسو',
                'freeQuantity' => 5,
                'price'        => 15.50,
                'description'  => 'رواية مشوقة حول الحياة والموت والفرص الجديدة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'يوليوس قيصر',
                'author'       => 'ويليام شكسبير',
                'freeQuantity' => 5,
                'price'        => 12.00,
                'description'  => 'مسرحية تاريخية تراجيدية حول المؤامرة والولاء والسلطة',
                'category_id'  => $drama->id,
            ],

            // --- الصورة الثانية ---
            [
                'name'         => 'الأبله (الجزء الأول)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 5,
                'price'        => 16.00,
                'description'  => 'الجزء الأول من رواية كلاسيكية حول البراءة في مجتمع مضطرب',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الأبله (الجزء الثاني)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 5,
                'price'        => 16.00,
                'description'  => 'الجزء الثاني من رواية الأبله وصراعات الأمير ميشكين',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الأخوة كارامازوف (الجزء الأول)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 4,
                'price'        => 17.00,
                'description'  => 'الجزء الأول من الملحمة النفسية والفلسفية الشهيرة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الأخوة كارامازوف (الجزء الثاني)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 4,
                'price'        => 17.00,
                'description'  => 'الجزء الثاني من رواية الأخوة كارامازوف',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الأخوة كارامازوف (الجزء الثالث)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 4,
                'price'        => 17.00,
                'description'  => 'الجزء الثالث من رواية الأخوة كارامازوف',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الأخوة كارامازوف (الجزء الرابع)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 4,
                'price'        => 17.00,
                'description'  => 'الجزء الرابع والأخير من رواية الأخوة كارامازوف',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الأم الكبيرة وقصص أخرى',
                'author'       => 'غابرييل غارسيا ماركيز',
                'freeQuantity' => 4,
                'price'        => 13.50,
                'description'  => 'مجموعة قصصية بأسلوب الواقعية السحرية',
                'category_id'  => $stories->id,
            ],
            [
                'name'         => 'الإنسان المتمرد',
                'author'       => 'ألبير كامو',
                'freeQuantity' => 5,
                'price'        => 17.50,
                'description'  => 'دراسة فلسفية حول مفهوم التمرد والحرية في التاريخ',
                  'category_id'  => $philosophy->id,
            ],
            [
                'name'         => 'البصيرة',
                'author'       => 'جوزيه ساراماغو',
                'freeQuantity' => 4,
                'price'        => 16.50,
                'description'  => 'رواية سياسية واجتماعية ساخرة حول الديمقراطية والسلطة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'التحول',
                'author'       => 'فرانز كافكا',
                'freeQuantity' => 7,
                'price'        => 11.00,
                'description'  => 'رواية قصيرة شهيرة عن الاغتراب والتحول العبثي',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الجريمة والعقاب (الجزء الأول)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 5,
                'price'        => 17.50,
                'description'  => 'الجزء الأول من الرواية النفسية والفلسفية الشهيرة',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الجريمة والعقاب (الجزء الثاني)',
                'author'       => 'فيودور دوستويفسكي',
                'freeQuantity' => 5,
                'price'        => 17.50,
                'description'  => 'الجزء الثاني من رواية الجريمة والعقاب',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الجزيرة القرمزية',
                'author'       => 'ميخائيل بولغاكوف',
                'freeQuantity' => 3,
                'price'        => 12.50,
                'description'  => 'مسرحية ساخرة تنتقد الرقابة والبيروقراطية الفنية',
                'category_id'  => $drama->id,
            ],
            [
                'name'         => 'الحب في زمن الكوليرا',
                'author'       => 'غابرييل غارسيا ماركيز',
                'freeQuantity' => 6,
                'price'        => 18.50,
                'description'  => 'رواية رومانسية كلاسيكية عن الحب والانتظار عبر عقود',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الحرب والسلام (الجزء الأول)',
                'author'       => 'ليو تولستوي',
                'freeQuantity' => 4,
                'price'        => 18.00,
                'description'  => 'الجزء الأول من الملحمة التاريخية والاجتماعية الروسية',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الحرب والسلام (الجزء الثاني)',
                'author'       => 'ليو تولستوي',
                'freeQuantity' => 4,
                'price'        => 18.00,
                'description'  => 'الجزء الثاني من رواية الحرب والسلام',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الحرب والسلام (الجزء الثالث)',
                'author'       => 'ليو تولستوي',
                'freeQuantity' => 4,
                'price'        => 18.00,
                'description'  => 'الجزء الثالث من رواية الحرب والسلام',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الحرب والسلام (الجزء الرابع)',
                'author'       => 'ليو تولستوي',
                'freeQuantity' => 4,
                'price'        => 18.00,
                'description'  => 'الجزء الرابع والأخير من رواية الحرب والسلام',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الساحرة',
                'author'       => 'أغاثا كريستي',
                'freeQuantity' => 5,
                'price'        => 14.00,
                'description'  => 'رواية بوليسية مشوقة مليئة بالألغاز والمفاجآت',
                 'category_id'  => $mystery->id,
            ],
            [
                'name'         => 'السقطة',
                'author'       => 'ألبير كامو',
                'freeQuantity' => 5,
                'price'        => 13.50,
                'description'  => 'رواية فلسفية حول الشعور بالذنب والنفاق الإنساني',
                'category_id'  => $novels->id,
            ],
            [
                'name'         => 'الشقيقات الثلاث',
                'author'       => 'أنطون تشيخوف',
                'freeQuantity' => 4,
                'price'        => 12.00,
                'description'  => 'مسرحية كلاسيكية تتناول الطموح وخيبة الأمل في الحياة الروسية',
                'category_id'  => $drama->id,
            ]
            
                ];


               foreach ($books as $book) {
            Book::updateOrCreate(
                [
                    'name'   => $book['name'],
                    'author' => $book['author'],
                ],
                $book
            );
        }
    }
}

