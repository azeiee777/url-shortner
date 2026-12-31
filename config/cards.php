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

    // Emails about answers share a mailbox with sign-up codes, so they are capped.
    'alerts' => ['site_per_day' => 150, 'address_per_day' => 20, 'card_per_hour' => 6],

    'limits' => ['name' => 40, 'headline' => 60, 'message' => 600, 'note' => 200, 'voice_seconds' => 30],

    // "look" is the envelope, the paper and the name in the sky (light, deep, halo). "day" scenes have a bright sky.
    'scenes' => [
        'midnight' => ['name' => 'Midnight fireworks', 'copy' => 'A city by the water', 'music' => 'auld', 'colour' => '#141a4a', 'touch' => 'Tap the sky to set off a firework',
            'look' => ['name' => ['#fff4cf', '#ffb93f', '#0a0c33'], 'paper' => '#26349a', 'ink' => '#fdeccb', 'accent' => '#ffcf74', 'env' => '#c9364b', 'deep' => '#9c2036', 'lining' => '#ffd9a0', 'wax' => '#f3b13f', 'stamp' => '#6d3c00']],
        'gala' => ['name' => 'Golden gala', 'copy' => 'Black, gold and champagne', 'music' => 'auld', 'colour' => '#3a2a10', 'touch' => 'Tap for a burst of gold',
            'look' => ['name' => ['#fffbe9', '#e2b24a', '#0b0703'], 'paper' => '#14100b', 'ink' => '#f6ead0', 'accent' => '#e8bd5f', 'env' => '#1d1711', 'deep' => '#0e0b07', 'lining' => '#e0b354', 'wax' => '#d9a63f', 'stamp' => '#2a1a00']],
        'lanterns' => ['name' => 'Sky lanterns', 'copy' => 'Hundreds rise over a lake', 'music' => 'piano', 'colour' => '#5a2350', 'touch' => 'Tap to let a lantern go',
            'look' => ['name' => ['#fff3da', '#ff9f5a', '#260a3d'], 'paper' => '#ffe6bd', 'ink' => '#4a1430', 'accent' => '#b0361f', 'env' => '#f4a340', 'deep' => '#d97b22', 'lining' => '#7d2342', 'wax' => '#a51f3c', 'stamp' => '#ffe0b0']],
        'rangoli' => ['name' => 'Rangoli and diyas', 'copy' => 'Drawn in front of them', 'music' => 'santoor', 'colour' => '#8a1246', 'touch' => 'Tap to scatter petals',
            'look' => ['name' => ['#fff6cd', '#ffc52e', '#3d0627'], 'paper' => '#ffb51f', 'ink' => '#57072f', 'accent' => '#a30d4c', 'env' => '#12998a', 'deep' => '#0b7469', 'lining' => '#ffd66b', 'wax' => '#e5236d', 'stamp' => '#fff0d8']],
        'snow' => ['name' => 'Northern lights', 'copy' => 'Snow around a warm cabin', 'music' => 'snowfall', 'colour' => '#0c3a47', 'touch' => 'Tap for a flurry of snow',
            'look' => ['name' => ['#f2fffb', '#6ff0cb', '#042433'], 'paper' => '#e8f6f4', 'ink' => '#0a3540', 'accent' => '#0d7c71', 'env' => '#d7ecec', 'deep' => '#a7cdd0', 'lining' => '#0f5b60', 'wax' => '#c02b3e', 'stamp' => '#ffe9e4']],
        'sunrise' => ['name' => 'First sunrise', 'copy' => 'Kites over misty hills', 'music' => 'golden', 'colour' => '#f08a4b', 'touch' => 'Tap to throw colour', 'day' => true,
            'look' => ['name' => ['#b3145a', '#6a1b8f', '#fff1dc'], 'paper' => '#ffffff', 'ink' => '#45173a', 'accent' => '#cf2a5e', 'env' => '#6a3bb5', 'deep' => '#4e278f', 'lining' => '#ffd0a0', 'wax' => '#ffc93c', 'stamp' => '#6b3500']],
        'party' => ['name' => 'Mirror ball', 'copy' => 'Confetti and a dance floor', 'music' => 'city', 'colour' => '#c2185b', 'touch' => 'Tap for confetti',
            'look' => ['name' => ['#fff3f8', '#ff8cc2', '#2a0420'], 'paper' => '#b00f4e', 'ink' => '#fff2f6', 'accent' => '#ffdc6e', 'env' => '#1fc4d8', 'deep' => '#0f93a8', 'lining' => '#ffe066', 'wax' => '#ff2f7d', 'stamp' => '#ffffff']],
        'blossom' => ['name' => 'Moonlit blossom', 'copy' => 'Petals under a full moon', 'music' => 'piano', 'colour' => '#7d3a6e', 'touch' => 'Tap to shake the branches',
            'look' => ['name' => ['#fff5f9', '#ff9cc4', '#2a0f3f'], 'paper' => '#fff0f5', 'ink' => '#43163a', 'accent' => '#b8265f', 'env' => '#f59bbd', 'deep' => '#dd6f9b', 'lining' => '#7a2a5e', 'wax' => '#8d1f4f', 'stamp' => '#ffe3ee']],
        'galaxy' => ['name' => 'Among the stars', 'copy' => 'Shooting stars and a ringed planet', 'music' => 'snowfall', 'colour' => '#2b2070', 'touch' => 'Tap to light a star',
            'look' => ['name' => ['#ffffff', '#8fd3ff', '#0a0626'], 'paper' => '#1c1550', 'ink' => '#ece8ff', 'accent' => '#9fe0ff', 'env' => '#5b3fd6', 'deep' => '#3f28a4', 'lining' => '#c3b4ff', 'wax' => '#7fe3f0', 'stamp' => '#0b3a4a']],
    ],

    // Sets the sender can choose instead of the scene's own. "day" is the name on a daylight sky.
    'colours' => [
        'gold' => ['title' => 'Black and gold', 'day' => ['#8a5a00', '#4a2f00', '#fff6e0'], 'name' => ['#fffbe9', '#e2b24a', '#0b0703'], 'paper' => '#14100b', 'ink' => '#f6ead0', 'accent' => '#e8bd5f', 'env' => '#1d1711', 'deep' => '#0e0b07', 'lining' => '#e0b354', 'wax' => '#d9a63f', 'stamp' => '#2a1a00'],
        'rose' => ['title' => 'Rose gold', 'day' => ['#a8234a', '#6b1836', '#fff1ec'], 'name' => ['#fff3ee', '#f2a48f', '#3a0f1e'], 'paper' => '#fff1ec', 'ink' => '#4b1a24', 'accent' => '#b2384f', 'env' => '#e9a79a', 'deep' => '#cf8176', 'lining' => '#8c2f45', 'wax' => '#9d2a44', 'stamp' => '#ffe6de'],
        'emerald' => ['title' => 'Emerald', 'day' => ['#0b5c3c', '#073d28', '#f3fff2'], 'name' => ['#fffbe0', '#7fe0a6', '#04281a'], 'paper' => '#0c5a3c', 'ink' => '#f4f7dc', 'accent' => '#f0cf74', 'env' => '#0f7a50', 'deep' => '#095a3a', 'lining' => '#f2dc9a', 'wax' => '#e3b64e', 'stamp' => '#3f2700'],
        'royal' => ['title' => 'Royal purple', 'day' => ['#5a1fa8', '#35106c', '#fbf3ff'], 'name' => ['#fff8ff', '#cf9dff', '#1a0638'], 'paper' => '#4a1f8f', 'ink' => '#f6ecff', 'accent' => '#ffd36b', 'env' => '#7a35d8', 'deep' => '#5920a8', 'lining' => '#ffd98c', 'wax' => '#f0b63d', 'stamp' => '#4b2a00'],
        'ivory' => ['title' => 'Ivory', 'day' => ['#6b4310', '#3b2407', '#fffaf0'], 'name' => ['#fffdf5', '#ecd9b0', '#1f1610'], 'paper' => '#fffaf0', 'ink' => '#33271c', 'accent' => '#8a5a1f', 'env' => '#f3e6cd', 'deep' => '#dcc9a5', 'lining' => '#a9783a', 'wax' => '#7c2f2a', 'stamp' => '#ffeedd'],
        'crimson' => ['title' => 'Crimson', 'day' => ['#a3152a', '#650a18', '#fff3ea'], 'name' => ['#fff6ea', '#ff8f7a', '#34040c'], 'paper' => '#a3152a', 'ink' => '#fff0e2', 'accent' => '#ffd27a', 'env' => '#d92b41', 'deep' => '#a9182d', 'lining' => '#ffdf9e', 'wax' => '#f2b445', 'stamp' => '#5c2c00'],
        'ocean' => ['title' => 'Ocean blue', 'day' => ['#0b4f86', '#062f54', '#f0faff'], 'name' => ['#f4fdff', '#74d0f5', '#04203a'], 'paper' => '#0b4f86', 'ink' => '#eaf8ff', 'accent' => '#ffd98a', 'env' => '#1787c9', 'deep' => '#0c659c', 'lining' => '#bfeaff', 'wax' => '#ffc04d', 'stamp' => '#573000'],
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
