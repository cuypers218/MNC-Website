<?php
// The five Hub Shop products, with the same words and prices as the Hub (copied Dec 10, 2026).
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
      'The paid follow-up to the free Someday List Builder',
      'More room to plan out what\'s next on your list',
      'Digital Edition, an interactive fillable PDF: type your answers and tick the boxes right on your phone, tablet or computer.',
      'Print Edition PDF: print it and write by hand.',
    ],
    'after' => 'Download both versions right after checkout. They stay in My Library.',
  ],
  'workbook' => [
    'title' => 'Now What? Workbook', 'price' => '9.99', 'label' => '$9.99', 'format' => 'PDF',
    'moment' => 'Solo mom. Empty nest. Now what?',
    'note' => [
      'When my Gabby left, I didn\'t know where to start, and I had no one to talk to.',
      'This workbook is where I started. Writing it out, one page at a time, and looking at what I wanted next.',
    ],
    'inside' => [
      'Book 1 of Reclaiming You: Acknowledging the Shift',
      'Activities like What Survived, What Got Buried and Your Core Values',
      'A PDF you download here, also sold in paperback on Amazon',
    ],
    'after' => 'Download it right after checkout. It stays in My Library.',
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
];
