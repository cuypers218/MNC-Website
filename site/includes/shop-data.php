<?php
// The Hub Shop products, with the same words and prices as the Hub (copied Dec 10, 2026; three added Dec 23;
// My Year, My Way added Dec 23). GOLD STANDARD: every Hub product is added here in the same release.
// When a price or description changes in the Hub, change it here too.
$products = [
  'garage-sale' => [
    'title' => 'Garage Sale Planner', 'price' => '14.99', 'label' => '$14.99', 'format' => 'Interactive tool',
    'moment' => 'Their old rooms could be anything now.',
    'note' => [
      'When my kids left, a lot of their things stayed behind. Deciding what to keep took time, and I let it.',
      'The rest turned into open space and a little extra cash. So I put the whole sale in one place: pricing, signs, and sale day.',
    ],
    'inside' => [
      'An item list and a pricing guide, so you\'re not doing math at 11pm',
      'Signs you can preview and print',
      'Help writing your ad and getting the word out',
      'Prep, safety, and sale-day checklists',
      'A sales log that adds up what you made',
      'Where to sell what\'s left, and a place to keep the memories that went with it',
    ],
    'after' => 'Opens in your Hub after checkout, and stays in My Library.',
    'cover' => 'garage-sale-cover.webp',
    'screenshot' => 'garage-sale-look-inside.png',
    'screen' => 'Sort + Price screen with sample sale items',
  ],
  'cooking' => [
    'title' => 'Cooking for One', 'price' => '19.99', 'label' => '$19.99', 'format' => 'Interactive tool',
    'moment' => 'It\'s 6pm, and dinner is all yours.',
    'note' => [
      'For years I stretched the food budget to feed a whole house. When it got quiet, cooking for one felt strange at first.',
      'Then I started to see it differently. My plate. My recipes. My night. So I made a plan for it, one week at a time.',
    ],
    'inside' => [
      'A week of meals laid out by day: breakfast, lunch, dinner, and a snack',
      'A grocery list that fills in from your plan, sorted into produce, protein, dairy, and pantry',
      'Meal ideas for one, for the nights nothing comes to mind',
      'Kitchen Rescue: take a photo of your fridge or pantry and see what you can make from what you already have',
      'Saved to your Hub, so it\'s on your phone at the store',
    ],
    'after' => 'Opens in your Hub after checkout, and stays in My Library.',
    'cover' => 'cooking-cover.webp',
    'screenshot' => 'cooking-look-inside.png',
    'screen' => 'My Week with sample meals',
  ],
  'someday-companion' => [
    'title' => 'The Someday List Companion', 'price' => '4.99', 'label' => '$4.99', 'format' => 'PDF: digital + print',
    'moment' => 'That list of things you\'ll do someday. Someday could be now.',
    'note' => [
      'For years my someday list lived in my head, behind everything the kids needed.',
      'Writing it down came first. Planning one of them came next. That\'s what the Companion is for.',
    ],
    'inside' => [
      'You get two versions: an interactive Digital Edition and a Print Edition.',
      'The paid follow-up to the free Someday List Builder',
      'More room to plan out what\'s next on your list',
      'Digital Edition, an interactive fillable PDF: type your answers and tick the boxes right on your phone, tablet or computer.',
      'Print Edition PDF: print it and write by hand.',
    ],
    'after' => 'Download both versions right after checkout. They stay in My Library.',
  ],
  'workbook' => [
    'title' => 'Now What? Workbook', 'price' => '9.99', 'label' => '$9.99', 'format' => 'PDF: digital + print',
    'moment' => 'Solo mom. Empty nest. Now what?',
    'note' => [
      'When my Gabby left, I didn\'t know where to start, and I had no one to talk to.',
      'This workbook is where I started. Writing it out, one page at a time, and looking at what I wanted next.',
    ],
    'inside' => [
      'You get two versions: an interactive Digital Edition and a Print Edition.',
      'Book 1 of Reclaiming You: Acknowledging the Shift',
      'Activities like What Survived, What Got Buried and Your Core Values',
      'Digital Edition, an interactive fillable PDF: type your answers right on your phone, tablet or computer.',
      'Print Edition PDF: print it and write by hand. It\'s also sold as a paperback on Amazon.',
    ],
    'after' => 'Download both versions right after checkout. They stay in My Library.',
  ],
  'goals-habits' => [
    'title' => 'Empty Nest Goals & Habits Bundle', 'price' => '17.99', 'label' => '$17.99', 'format' => 'PDF bundle + online tracker',
    'moment' => 'What do you want your days to look like now that the kids have moved out?',
    'note' => [
      'This 30-day workbook helps you choose three meaningful goals, build three habits that support them, and find a rhythm that feels like yours.',
      'Your bundle includes two editions of the workbook and an online companion tracker.',
    ],
    'inside' => [
      'Print Edition PDF: download and print the workbook to complete by hand.',
      'Digital Edition, an interactive fillable PDF: type your answers and fill in the exercises right on your device.',
      'Online Habit Tracker: check off up to three habits each day and see what you completed over the past seven days.',
      'Today View: a compact screen for a quick daily check-in. Add it to your phone\'s home screen and checking off your day is one tap.',
      'Start Here guide and Printable QR Card: tap Open My Habit Tracker, scan the code with your phone, or type the short web address on your laptop.',
      'The tracker lives in your Hub and saves to your account, so your checkmarks are on your phone, tablet, and computer. No app to download.',
    ],
    'after' => 'Download or read the workbook right after checkout. It stays in My Library.',
    'cover' => 'goals-habits-cover.webp',
    'screenshot' => 'goals-habits-look-inside.png',
    'screen' => 'My Habit Tracker with three sample habits and a week of checkmarks',
  ],
  'room-rental' => [
    'title' => 'The Room Rental Guide', 'price' => '14.99', 'label' => '$14.99', 'format' => 'Interactive app',
    'moment' => 'For when you\'re ready to share your home, for a little company or a little extra income.',
    'note' => [
      'I walk past their old rooms and I stop. I started wondering what one of those rooms could be now.',
      'Every guide I found was written for landlords, or for couples doing this together. Not for a mom doing it alone. So I made the one I wanted.',
    ],
    'inside' => [
      'Am I ready? A few honest questions about sharing your home, before anything else.',
      'Local rules: Google search buttons filled in for your city, county and state, plus the calls to make to your HOA, lender and insurance.',
      'Your price: look up rooms near you, then see what you\'d keep after costs, and pick what\'s included.',
      'House rules: a checklist you tick, reword and add to, that prints as one page.',
      'Who you\'re looking for, where to find them (like Silvernest and SpareRoom), and a listing you can copy.',
      'Your own interview questions, notes on each person you meet, and a side-by-side view.',
      'Screening and safety checklists, a roommate agreement to fill in and print, and a plan for the first 30 days.',
      'Works on your phone and computer and saves to your account. Print any step when you need it on paper.',
    ],
    'after' => 'Opens in your Hub after checkout, and stays in My Library.',
    'cover' => 'room-rental-cover.webp',
    'screenshot' => 'room-rental-look-inside.webp',
    'screen' => 'The Room Rental Guide home screen: Next up, and each tool with where you are in it',
  ],
  'weekend-jar' => [
    'title' => 'The Weekend Idea Jar', 'price' => '7.99', 'label' => '$7.99', 'format' => 'Interactive app',
    'moment' => 'Two jars of weekend ideas, one for going out and one for staying in.',
    'note' => [
      'Coming up with something new to do is harder than it sounds. And trying things on your own can feel a little scary at first. I know, because I felt it too.',
      'So I filled two jars with ideas, one for going out and one for staying in. Some are small and easy. Some ask you to be a little brave. None of them have to be done perfectly.',
    ],
    'inside' => [
      'Tap a jar and a little scroll comes out with one weekend idea and three ways to try it.',
      'Save the ones you like with a heart, and jot notes right on the card.',
      'Want a different one? Pull another, or give your phone a little shake.',
      'Print a whole jar as cut-out strips for a real jar on your counter.',
      'Works on your phone and computer, with its own icon for your home screen.',
    ],
    'after' => 'Opens in your Hub after checkout, and stays in My Library.',
    'cover' => 'weekend-jar-cover.webp',
    'screenshot' => 'weekend-jar-look-inside.webp',
    'screen' => 'The two jars, Going Out and Staying In, ready for a tap',
  ],
  'when-your-house-gets-quiet' => [
    'title' => 'When Your House Gets Quiet', 'price' => '4.99', 'label' => '$4.99', 'format' => 'PDF: digital + print',
    'moment' => 'A gentle support workbook for the harder days of the empty nest.',
    'note' => [
      'This workbook is for the days that feel especially quiet, heavy, lonely, or off. It is not meant to ask a lot from you. It is meant to meet you where you are.',
      'You can do one page, a few pages, or circle back later. There is no right pace.',
    ],
    'inside' => [
      'You get two versions: an interactive Digital Edition and a Print Edition.',
      'Short pages you can do one at a time: an Emotional Check-In, What Feels Hard Today, When I Feel Overwhelmed, Small Comforts for Today, My Support System, A Simple Reach-Out Plan and more.',
      'Digital Edition, an interactive fillable PDF: type and tap your answers right on your phone, tablet or computer.',
      'Print Edition PDF: print it and fill it in by hand.',
    ],
    'after' => 'Download both versions right after checkout. They stay in My Library.',
    'cover' => 'when-your-house-gets-quiet-cover.webp',
    'screenshot' => 'when-your-house-gets-quiet-look-inside.webp',
    'screen' => 'The Emotional Check-In page from the Digital Edition',
  ],
  'beautiful-seasons' => [
    'title' => 'Beautiful Seasons Coloring Book', 'price' => '4.99', 'label' => '$4.99', 'format' => 'Printable PDF',
    'moment' => 'Sometimes you feel like coloring because you can.',
    'note' => [
      'I personally love coloring, and I hope you\'ll enjoy these seasonal images as much as I do.',
      'There\'s coffee in a snowy gazebo, a flower stand with a bicycle out front, a chair by the lake, and a covered bridge in the fall. Start with your favorite.',
    ],
    'inside' => [
      '20 full-page scenes, five each for winter, spring, summer, and fall',
      'Clear lines and big open spaces to color',
      'Letter size (8.5 x 11), ready to print at home',
      'Print any page again, as many times as you like, for yourself',
    ],
    'after' => 'Download it right after checkout. It stays in My Library.',
    'cover' => 'beautiful-seasons-cover.webp',
    'screenshot' => 'beautiful-seasons-look-inside.webp',
    'screen' => 'Four of the 20 pages, one from each season: a winter window seat, a spring picnic, a summer sundae shop, and a fall fire',
  ],
  'my-year-my-way' => [
    'title' => 'My Year, My Way', 'price' => '5.99', 'label' => '$5.99', 'format' => 'PDF: digital + print',
    'moment' => 'A whole year of pages that are about you, not anyone else\'s schedule.',
    'note' => [
      'I made this for 2027: a place for my goals, the things I\'m grateful for, and the small daily rhythms that make a week feel like mine.',
      'The daily pages have no dates printed on them, so you can start on any day of the year.',
    ],
    'inside' => [
      'You get two versions: an interactive Digital Edition and a Print Edition.',
      'My 2027 Vision, 2027 Goals & Intentions, and a full 2027 calendar',
      'Daily pages: My Day, My Morning Rhythm, Evening Reflection and a Daily Gratitude Journal',
      'Trackers for habits, mood and energy, water, meals, movement, sleep and screen time',
      'My People, How I\'m Really Doing, My Month, and a Year-End Reflection with Possibilities for 2028',
      'Digital Edition, an interactive fillable PDF: type and tap right on your phone, tablet or computer',
      'Print Edition PDF: print the pages you want and fill them in by hand',
    ],
    'after' => 'Download both versions right after checkout. They stay in My Library.',
    'cover' => 'my-year-my-way-cover.webp',
    'screenshot' => 'my-year-my-way-look-inside.webp',
    'screen' => 'The My Day page from the Digital Edition',
  ],
  'discover-sewing' => [
    'title' => 'Discover Sewing', 'price' => '8.99', 'label' => '$8.99', 'format' => 'PDF: digital + print',
    'moment' => 'One little stitch. One new possibility.',
    'note' => [
      'I made this for the hobby that kept getting pushed to later. You can start with a needle, thread and a scrap of fabric. A sewing machine can come later.',
      'Pick one project you would use, like a bookmark, a set of coasters or a zipper pouch, and learn what that project needs. Nothing more.',
    ],
    'inside' => [
      'You get two versions: an interactive Digital Edition and a Print Edition.',
      'Beginner Guide, 22 pages: tools, fabric, hand stitches and machine basics, one lesson at a time',
      'Project & Pattern Book, 29 pages: 12 projects, from a felt winter house and a fabric bookmark to a zipper pouch and a pocket tote bag',
      '12 full-size printable patterns, one file per project, so you print only what you\'re making',
      'My Sewing Studio, 24 pages: plan your supplies and spending, practice stitches right on the page, and keep a record of everything you make',
      'Digital Edition: read on screen and type right into My Sewing Studio',
      'Print Edition: ink-friendly pages to print and fill in by hand',
      'Sew with me, inside your Hub: the fabric bookmark one step at a time, read aloud, with a place to ask questions as you go',
    ],
    'after' => 'Download both versions right after checkout. They stay in My Library.',
    'cover' => 'discover-sewing-cover.webp',
    'screenshot' => 'discover-sewing-look-inside.webp',
    'screen' => 'Project 01 from the Project & Pattern Book: the felt winter house keepsake',
  ],
];

// The Shop's aisles, the same four as the Hub Shop. Every product sits in exactly one.
$shop_categories = [
  'workbooks' => ['name' => 'Workbooks', 'line' => 'Pages to think, write and figure out what comes next.',
    'slugs' => ['workbook', 'someday-companion', 'when-your-house-gets-quiet']],
  'everyday-living' => ['name' => 'Everyday Living', 'line' => 'For your meals, your weekends, your habits and the year ahead.',
    'slugs' => ['my-year-my-way', 'goals-habits', 'cooking', 'weekend-jar']],
  'home-and-money' => ['name' => 'Home & Money', 'line' => 'Your space, your things, and a little extra money.',
    'slugs' => ['garage-sale', 'room-rental']],
  'hobbies-and-crafts' => ['name' => 'Hobbies & Crafts', 'line' => 'Something new to make with your own hands.',
    'slugs' => ['beautiful-seasons', 'discover-sewing']],
];
// Anything not placed above still shows, under More.
$placed = array_merge(...array_map(fn($c) => $c['slugs'], array_values($shop_categories)));
$unplaced = array_values(array_diff(array_keys($products), $placed));
if ($unplaced) $shop_categories['more'] = ['name' => 'More', 'line' => '', 'slugs' => $unplaced];
