<?php

// Everything someone can choose while making a greeting card. The art lives in public/js/cards-scenes.js
// and the music is written by resources/music/compose.py, so a new key here needs a match there.
return [
    // Mobile networks put thousands of people behind one address, so the address limit is far higher than the visitor one.
    'guest_per_day' => 15,
    'address_per_day' => 400,
    'member_per_day' => 200,
    'site_guest_per_hour' => 6000,
    'guest_days' => 60,

    'limits' => ['name' => 40, 'headline' => 60, 'message' => 600, 'note' => 200, 'voice_seconds' => 30],

    'scenes' => [
        'midnight' => ['name' => 'Midnight fireworks', 'copy' => 'A city by the water', 'music' => 'auld', 'colour' => '#141a4a', 'touch' => 'Tap the sky to set off a firework'],
        'lanterns' => ['name' => 'Sky lanterns', 'copy' => 'Hundreds rise over a lake', 'music' => 'piano', 'colour' => '#5a2350', 'touch' => 'Tap to let a lantern go'],
        'rangoli' => ['name' => 'Rangoli and diyas', 'copy' => 'Drawn in front of them', 'music' => 'santoor', 'colour' => '#8a1246', 'touch' => 'Tap to scatter petals'],
        'snow' => ['name' => 'Northern lights', 'copy' => 'Snow around a warm cabin', 'music' => 'snowfall', 'colour' => '#0c3a47', 'touch' => 'Tap for a flurry of snow'],
        'sunrise' => ['name' => 'First sunrise', 'copy' => 'Kites over misty hills', 'music' => 'golden', 'colour' => '#f08a4b', 'touch' => 'Tap to throw colour'],
        'party' => ['name' => 'Mirror ball', 'copy' => 'Confetti and a dance floor', 'music' => 'city', 'colour' => '#c2185b', 'touch' => 'Tap for confetti'],
    ],

    // "drop" is the second the full arrangement arrives; the countdown ends on it.
    'music' => [
        'auld' => ['name' => 'Auld Lang Syne', 'copy' => 'Music box and strings', 'drop' => 8.571, 'loop' => 45.714286],
        'piano' => ['name' => 'Still here', 'copy' => 'Slow solo piano', 'drop' => 9.6, 'loop' => 38.4],
        'santoor' => ['name' => 'Aangan', 'copy' => 'Santoor, flute and tabla', 'drop' => 8.0, 'loop' => 42.666667],
        'snowfall' => ['name' => 'Snowfall', 'copy' => 'Soft lo-fi keys', 'drop' => 9.6, 'loop' => 38.4],
        'golden' => ['name' => 'First light', 'copy' => 'Bright strings and claps', 'drop' => 8.727, 'loop' => 34.909091],
        'city' => ['name' => 'Twelve o’clock', 'copy' => 'Dance floor energy', 'drop' => 8.0, 'loop' => 32.0],
        'none' => ['name' => 'No music', 'copy' => 'Only the fireworks', 'drop' => 6.0, 'loop' => 0],
    ],

    'lettering' => [
        'hand' => ['name' => 'Handwritten', 'sample' => 'With love'],
        'grand' => ['name' => 'Grand', 'sample' => 'With love'],
        'plain' => ['name' => 'Modern', 'sample' => 'With love'],
    ],

    'occasions' => [
        'new-year' => ['name' => 'New Year', 'wishes' => [
            ['For family', 'You are the reason home feels like home. May this year be gentle with you, and may we get many more evenings around the same table.'],
            ['For parents', 'Everything good in me started with you. This year I want to call more, visit more, and worry you a little less.'],
            ['For a friend', 'Another year of terrible jokes, late calls and you picking up every time. Thank you for being my person. Let us make this one ridiculous.'],
            ['For someone you love', 'Out of everything this year gave me, you are the part I would keep. I cannot wait to spend the next one beside you.'],
            ['Far away', 'There are a lot of miles between us tonight. When the clock strikes twelve, know that I am thinking of you.'],
            ['After a hard year', 'I know this one was heavy. You carried it anyway, and I noticed. May the new year be lighter, and may you let us help.'],
            ['For a colleague', 'Thank you for the patience, the good ideas and the calm on difficult days. Wishing you a year of work you are proud of and time to rest.'],
        ]],
        'birthday' => ['name' => 'Birthday', 'wishes' => [
            ['Warm', 'I hope today is full of small things you love: good food, a long call, and somebody singing badly. I am so glad you were born.'],
            ['Funny', 'You are not getting older, you are becoming a classic. Eat the cake first and ask questions later.'],
        ]],
        'thank-you' => ['name' => 'Thank you', 'wishes' => [
            ['Heartfelt', 'You may have forgotten it already, but I have not. What you did made a real difference to me. Thank you.'],
        ]],
        'congratulations' => ['name' => 'Congratulations', 'wishes' => [
            ['Proud', 'I saw how hard you worked when nobody was watching. This is yours, all of it. Enjoy every minute.'],
        ]],
        'love' => ['name' => 'Just because', 'wishes' => [
            ['Missing you', 'There is no occasion. I thought of you today, smiled, and wanted you to know.'],
        ]],
    ],

    // Headline in each language, then a short wish. :year is replaced.
    'languages' => [
        'en' => ['English', 'Happy New Year', null],
        'hi' => ['हिन्दी', 'नया साल मुबारक', 'आपका हर दिन खुशियों से भरा हो, हर सपना पूरा हो और अपनों का साथ हमेशा बना रहे। नए साल की ढेर सारी शुभकामनाएँ!'],
        'ur' => ['اردو', 'نیا سال مبارک', 'دعا ہے کہ نیا سال آپ کے لیے خوشیاں، صحت اور سکون لے کر آئے۔'],
        'bn' => ['বাংলা', 'শুভ নববর্ষ', 'নতুন বছর তোমার জীবনে আনন্দ, শান্তি আর সুস্বাস্থ্য নিয়ে আসুক।'],
        'mr' => ['मराठी', 'नवीन वर्षाच्या शुभेच्छा', 'नवीन वर्ष तुम्हाला आनंदाचे, आरोग्याचे आणि भरभराटीचे जावो.'],
        'gu' => ['ગુજરાતી', 'નવા વર્ષની શુભેચ્છાઓ', 'નવું વર્ષ તમારા જીવનમાં સુખ, શાંતિ અને સમૃદ્ધિ લાવે.'],
        'pa' => ['ਪੰਜਾਬੀ', 'ਨਵਾਂ ਸਾਲ ਮੁਬਾਰਕ', 'ਨਵਾਂ ਸਾਲ ਤੁਹਾਡੇ ਲਈ ਖੁਸ਼ੀਆਂ ਅਤੇ ਚੰਗੀ ਸਿਹਤ ਲੈ ਕੇ ਆਵੇ।'],
        'ta' => ['தமிழ்', 'புத்தாண்டு வாழ்த்துக்கள்', 'இந்த புத்தாண்டு உங்களுக்கு மகிழ்ச்சியும் நலமும் தரட்டும்.'],
        'te' => ['తెలుగు', 'నూతన సంవత్సర శుభాకాంక్షలు', 'ఈ కొత్త సంవత్సరం మీకు ఆనందం, ఆరోగ్యం ఇవ్వాలని కోరుకుంటున్నాను.'],
        'kn' => ['ಕನ್ನಡ', 'ಹೊಸ ವರ್ಷದ ಶುಭಾಶಯಗಳು', 'ಹೊಸ ವರ್ಷ ನಿಮಗೆ ಸಂತೋಷ ಮತ್ತು ಆರೋಗ್ಯ ತರಲಿ.'],
        'ml' => ['മലയാളം', 'പുതുവത്സരാശംസകൾ', 'ഈ പുതുവർഷം നിങ്ങൾക്ക് സന്തോഷവും ആരോഗ്യവും നൽകട്ടെ.'],
        'ar' => ['العربية', 'سنة جديدة سعيدة', 'أتمنى لك عامًا مليئًا بالفرح والصحة والسلام.'],
        'es' => ['Español', 'Feliz Año Nuevo', 'Que este año te traiga salud, calma y muchos motivos para sonreír.'],
        'fr' => ['Français', 'Bonne année', 'Que cette année t’apporte la santé, la joie et beaucoup de beaux moments.'],
        'pt' => ['Português', 'Feliz Ano Novo', 'Que este ano traga saúde, paz e muitos motivos para sorrir.'],
        'de' => ['Deutsch', 'Frohes neues Jahr', 'Ich wünsche dir ein Jahr voller Gesundheit, Freude und schöner Momente.'],
        'id' => ['Indonesia', 'Selamat Tahun Baru', 'Semoga tahun ini membawa kesehatan, kebahagiaan, dan kedamaian.'],
        'zh' => ['中文', '新年快乐', '愿新的一年里，你平安健康，心想事成。'],
        'ja' => ['日本語', '明けましておめでとう', '新しい一年が、笑顔と幸せにあふれる年になりますように。'],
    ],
];
