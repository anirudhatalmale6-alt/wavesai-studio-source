# WavesAI Studio - Source Code Export

## Site
- **URL**: https://wavesaistudio.com
- **Platform**: WordPress + WooCommerce + Elementor + Astra Theme
- **Hosting**: Hostinger

## Core Plugin: WavesAI Studio (v2.0.0)
The main plugin file (`wp-content/plugins/wavesai-studio/wavesai-studio.php`) contains the entire platform logic in a single ~1.5MB PHP file (~24,000 lines).

## Features
- **AI Image Generation** - Leonardo AI integration
- **AI Chat** - ChatGPT (OpenAI) integration
- **Avatar Creator** - Leonardo AI + D-ID + HeyGen
- **AI Video Creator** - Video generation pipeline
- **Text to Speech** - OpenAI TTS
- **Sound Effects** - ElevenLabs integration
- **Credit System** - WooCommerce-based credit purchase and consumption
- **User Dashboard** - Generation history, credit balance, usage tracking

## API Integrations
- Leonardo AI (image generation, avatar creation)
- OpenAI / ChatGPT (chat, text-to-speech)
- D-ID (talking avatars)
- HeyGen (video avatars)
- ElevenLabs (sound effects)
- Stripe (payments via WooCommerce)

## Directory Structure
```
wp-content/
├── plugins/
│   └── wavesai-studio/
│       └── wavesai-studio.php     # Core plugin (~24,000 lines)
└── themes/
    └── astra/
        ├── functions.php           # Theme functions
        └── style.css               # Theme stylesheet
wpcode-snippets/
├── snippet-405-elementor-visual-control-fix.php
├── snippet-484-site-wide-header.js
└── snippet-530-heygen-avatar-feature-guide.php
plugin-list.txt                     # Active/inactive plugin inventory
```

## Notes
- API keys are stored in the WordPress database (`wp_options` table), not hardcoded in source
- Login URL is customized via WPS Hide Login: `/wavesai-secure/`
- LiteSpeed Cache is active for performance
- UpdraftPlus handles backups
- The WavesAI Lead Capture plugin is a separate custom plugin (not included in this export)

## WPCode Snippets
1. **Snippet 530** - HeyGen Avatar Feature Guide (PHP) - Adds HeyGen avatar guide content to feature page
2. **Snippet 484** - Site Wide Header (JS) - Menu toggle/dropdown behavior for WavesAI mega tools nav
3. **Snippet 405** - Elementor Visual Control Fix (PHP) - Removes CSS override that blocks Elementor visual controls
