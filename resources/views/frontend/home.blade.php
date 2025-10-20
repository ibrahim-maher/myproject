@extends('layouts.frontend')

@section('title', 'الموسيقار عبد العزيز ناصر - الصفحة الرئيسية')

@section('header-content')
<div class="customCssMainWrapper">
    <!-- Background floating elements -->

    <!-- Central circular hero element -->
    <div class="customCssHeroCircle">
        <!-- Replace this placeholder with your actual image -->
        <div class="customCssCircleContent"></div>
        <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
    </div>

    <a href="{{ route('art-works.national') }}" class="customCssNavButton customCssBtnTop">الاعمال الوطنية</a>
    <a href="{{ route('art-works.heritage') }}" class="customCssNavButton customCssBtnRight">الاعمال التراثية</a>
    <a href="{{ route('art-works.emotional') }}" class="customCssNavButton customCssBtnBottomRight">الاعمال العاطفية</a>
    <a href="{{ route('art-works.kids') }}" class="customCssNavButton customCssBtnBottomLeft">اغاني اطفال</a>
    <a href="{{ route('art-works.patriotic') }}" class="customCssNavButton customCssBtnLeft">الاعمال القومية</a>
</div>
@endsection

@section('content')
<!-- Artist Photo and Biography -->
<div class="content-section">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Artist Photo in Red Frame -->
            <div class="text-center mb-4">
                <div class="artist-bio-frame">
                    <img src="{{ asset('assets/images/artist-bio.jpg') }}" alt="عبد العزيز ناصر أحمد العبيدان">
                </div>
                <h3 style="color: #880202; margin-top: 15px; font-size: 1.8rem;">عبد العزيز ناصر أحمد العبيدان </h3>
            </div>

            <!-- Biography Text -->
            <div class="biography-content">
                <p>
                    مؤسس فرقة الأضواء أول فرقة فنية للمسرح والموسيقى والتي أنشأها مع مجموعة من شباب مدينة الدوحة الموهوبين
                    في فبراير 1966. كان لهذه الفرقة الفضل في بروز العديد من المواهب في مجال الغناء والمسرح على الساحة الفنية القطرية.
                    كما كان لفرقة الأضواء دورٌ في تكوين وتأسيس مراقبة الموسيقى والغناء بإذاعة قطر عام 1968 حيث انضم عدد من
                    أعضائها إلى المراقبة كموظفين رسميين وكنواة لتكوين أساس المراقبة
                </p>

                <p>
                    اهتم بالتراث الشعبي القطري وقدم أعمالاً غنائية استوحاها من ذلك التراث مثل: أم الحنايا – العايدو – الكركيعان الكرنكعوه
                    إلتحق بالمعهد العالي للموسيقى العربية بالقاهرة وحصل منه على شهادة البكالوريوس بتقدير امتياز عام 1977
                    اهتم بالأعمال الغنائية الإنسانية وقدم أعمالاً غنائية تناولت قضايا قومية وعاطفية مثل: المجاعة - أحبك يا قدس - محمد
                    رسول الله - آه يا بيروت – أصدّر للورق همي – تصدق – ولهان ومسير – حسايف – عندي أمل – آه لو تدري وتعلم – مغربيه –
                    سمعتك لو بتراوالي – يطرا علي الأول – قوس قزح
                </p>

                <p>
                    قدم أعمالاً غنائية وطنية مثل: الله يا عمري قطر – عيشي يا قطر– قطر يا قدر ومكتوب – هوى الدوحة – قطر بيت لكم وظلال –
                    عروس الأرض لحن العديد من الأناشيد الوطنية مثل: نشيد الشباب – يا قطر أنت الحياة – نشيد القسم والذي اعتمد كأول نشيد وطني رسمي
                    لدولة قطر عام 1996
                </p>

                <p>
                    يشغل منصب المراقب العام للموسيقى والغناء بالهيئة العامة للإذاعة والتلفزيون منذ عام 1980 ورئاسة لجنة مراقبة
                    النصوص والألحان
                </p>

                <p>حصل على العديد من شهادات التقدير وأوسمة التكريم والجوائز الخاصة منها:</p>

                <ul>
                    <li>وسام التكريم من قادة وملوك دول مجلس التعاون في مسقط – سلطنة عمان عام 1989</li>
                    <li>وسام التكريم من مهرجان الخليج السابع للإنتاج الإذاعي والتلفزيوني بمملكة البحرين عام 2001</li>
                    <li>وسام التكريم من معهد حلب للموسيقى بسوريا عام 2002</li>
                    <li>وسام التكريم من المهرجان العاشر للإنتاج الإذاعي والتلفزيوني بجمهورية مصر العربية عام 2004</li>
                    <li>جائزة الدولة التقديرية في مجال الموسيقى عام 2006</li>
                    <li>وسام التكريم من المجمع العربي للموسيقى عام 2013</li>
                    <li>جائزة (الأوبرا الذهبية) الخاصة في حفل توزيع جوائز الأوسكار للأوبرا والغناء الكلاسيكي الدوحة 2014</li>
                </ul>

                <p>حصلت مجموعة من أعماله الجوائز الذهبية وشهادات التقدير مثل:</p>

                <ul>
                    <li>أغنية (يا قدس يا حبيبتي) التي حصلت على الجائزة الذهبية في مهرجان القاهرة السابع للإذاعة والتلفزيون 2001</li>
                    <li>أغنية (الطفل والعصفور) التي حصلت على شهادة تقدير من مهرجان القاهرة السابع للإذاعة والتلفزيون 2001</li>
                    <li>أغنية (تصدق) من أداء لطفي بوشناق التي حصلت على جائزتين ذهبيتين عن- أفضل لحن وأفضل أداء من المهرجان العاشر
                        للإنتاج الإذاعي والتلفزيوني بجمهورية مصر العربية عام 2004</li>
                </ul>

                <p>
                    عضو مجلس أمناء أكاديمية الموسيقى في قطر<br>
                    ممثل دولة قطر في عضوية المجلس التنفيذي في المجمع العربي للموسيقى
                </p>

                <p>سجلت وطبعت مجموعة من أعماله الغنائية والموسيقية في ألبومات غنائية منها:</p>

                <div class="albums-list">
                    <div class="album-category">من وحي التراث القطري</div>
                    <div class="album-item">الإنسان والأرض</div>
                    <div class="album-item">ولهان ومسيّر</div>
                    <div class="album-item">وطن الإحساس</div>
                    <div class="album-item">عيشي يا قطر</div>
                    <div class="album-item">أصدّر للورق همي</div>
                    <div class="album-item">يا قدس يا حبيبتي</div>

                    <div class="album-category">من وحي التراث العربي</div>
                    <div class="album-item">لأجلك فلسطين</div>
                    <div class="album-item">قمعستان 2010</div>
                    <div class="album-item">أحبّك موت</div>
                </div>

                <p>
                    سفينة الأحزان 2013 والتي شارك في أدائها بجانب المطربين القطريين عدداً من كبار مطربي الوطن العربي أمثال..
                    (سعاد محمد – كارم محمود – لطفي بوشناق – علي الحجار – عبدالمجيد عبدالله – لطيفة – أحلام – إبراهيم حبيب –
                    نعيمة سميح – مدحت صالح – أصالة – هاني شاكر – ماجد المهندس – طلال سلامة – ريهام عبدالحكيم – صابر الرباعي – غادة رجب).
                </p>

                <p>
                    توفي صباح يوم الجمعة 22/7/2016 إثر اصابته بوعكة صحية و تمت الصلاة و دفنه في مقبرة مسيمير و تقديرا لجهوده تم
                    إطلاق اسمه على مسرح الريان اكبر مسرح مغلق في قطر بسوق واقف تحت اسم ((مسرح عبدالعزيز ناصر)) و ذلك يوم الاحد
                    24/7/2016 خلفا لاسمه السابق((مسرح الريان))
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('additional-styles')
<style>
    .artist-layout-container {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 40px 0;
        min-height: 400px;
    }

    .artist-circle-main {
        width: 280px;
        height: 280px;
        border-radius: 50%;
        border: 8px solid #DAA520;
        background: radial-gradient(circle, #880202 0%, #B22222 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        z-index: 2;
    }

    .artist-circle-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .category-buttons-layout {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
    }

    .category-btn {
        position: absolute;
        background: #880202;
        color: #F5DEB3;
        padding: 12px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid #DAA520;
        white-space: nowrap;
        z-index: 1;
        font-size: 1.1rem;
    }

    .category-btn:hover {
        background: #DAA520;
        color: #880202;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(218, 165, 32, 0.3);
        text-decoration: none;
    }

    .category-btn.top-right {
        top: 20px;
        right: 10px;
    }

    .category-btn.right {
        top: 50%;
        right: 0;
        transform: translateY(-50%);
    }

    .category-btn.bottom-right {
        bottom: 20px;
        right: 10px;
    }

    .category-btn.left {
        top: 50%;
        left: 0;
        transform: translateY(-50%);
    }

    .artist-bio-frame {
        width: 300px;
        height: 380px;
        margin: 0 auto;
        border: 5px solid #880202;
        border-radius: 15px;
        overflow: hidden;
        background: #f5f5f5;
    }

    .artist-bio-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .biography-content {
        text-align: justify;
        line-height: 1.8;
        color: #333;
        font-size: 5.1rem;
        direction: rtl;
        text-align: right;
    }

    .biography-content p {
        margin-bottom: 20px;
        text-indent: 30px;
        font-size: 1.7rem;
    }

    .biography-content ul {
        margin: 20px 0;
        padding-right: 40px;
        font-size: 22px;
    }

    .biography-content li {
        margin-bottom: 10px;
        list-style-type: disc;
        font-size: 1.5rem;
        line-height: 1.6;
    }

    .albums-list {
        margin: 20px 0;
        text-align: right;
    }

    .album-category {
        color: #880202;
        font-weight: 700;
        font-size: 1.7rem;
        margin: 15px 0 10px 0;
        line-height: 1.6;
    }

    .album-item {
        margin: 5px 0;
        padding-right: 20px;
        color: #555;
        font-size: 1.5rem;
        line-height: 1.6;
    }

    /* تحسين عناوين h3 في الصفحة الرئيسية */
    .content-section h3 {
        font-size: 1.8rem !important;
        color: #880202;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .artist-layout-container {
            min-height: 350px;
        }

        .artist-circle-main {
            width: 220px;
            height: 220px;
        }

        .category-btn {
            padding: 10px 20px;
            font-size: 1rem;
        }

        .category-btn.top-right {
            top: 10px;
            right: 5px;
        }

        .category-btn.bottom-right {
            bottom: 10px;
            right: 5px;
        }

        .artist-bio-frame {
            width: 260px;
            height: 320px;
        }

        .biography-content {
            font-size: 1rem;
            line-height: 1.7;
        }

        .biography-content p {
            text-indent: 25px;
            font-size: 1rem;
        }

        .biography-content ul {
            padding-right: 30px;
            font-size: 0.95rem;
        }

        .biography-content li {
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .album-category {
            font-size: 1.7rem;
        }

        .album-item {
            font-size: 0.95rem;
        }

        .content-section h3 {
            font-size: 1.6rem !important;
        }
    }

    @media (max-width: 576px) {
        .category-btn {
            position: relative;
            display: block;
            margin: 10px auto;
            width: 200px;
            text-align: center;
            font-size: 0.95rem;
            padding: 10px 18px;
        }

        .category-buttons-layout {
            position: relative;
            margin-top: 30px;
        }

        .artist-layout-container {
            flex-direction: column;
            min-height: auto;
        }

        .biography-content {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .biography-content p {
            font-size: 0.95rem;
            text-indent: 20px;
        }

        .biography-content ul,
        .biography-content li {
            font-size: 22px;
        }

        .album-category {
            font-size: 1rem;
        }

        .album-item {
            font-size: 0.9rem;
        }

        .content-section h3 {
            font-size: 1.4rem !important;
        }

        .artist-bio-frame {
            width: 240px;
            height: 300px;
        }
    }

    /* تحسينات إضافية للقراءة */
    .biography-content strong {
        font-size: 1.1rem;
        color: #880202;
    }

    .biography-content em {
        font-size: 1.05rem;
        color: #B22222;
    }

    /* تحسين تباعد النصوص */
    .biography-content br+br {
        line-height: 1.5;
    }
</style>
@endsection