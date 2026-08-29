# 🤖 OX Alpha — AI Chat Assistant for WordPress

Add a smart AI chat assistant with web search to any WordPress site in minutes.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-green)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple)
![License](https://img.shields.io/badge/license-GPLv2-orange)

---

## ✨ Features

| Feature | Description |
|---|---|
| 🤖 **AI-Powered Chat** | Connect OpenAI or Anthropic Claude using your own API key |
| 🌐 **Live Web Search** | Optional Tavily integration for up-to-date answers |
| 🧠 **Conversation Memory** | Context-aware conversations for each visitor session |
| 🏠 **Site-Aware Answers** | Automatically injects your site's pages into AI context |
| ⚡ **Two Embed Modes** | Shortcode `[ox_alpha_chat]` or floating chat bubble |
| 🔒 **Privacy-First** | Your API keys, your data — nothing sent to OX Alpha |
| ⚙️ **No Code Required** | Full admin settings panel |

---

## 📦 Installation

### From ZIP
1. Download the latest `ox-alpha.zip` from [Releases](../../releases)
2. WP Admin → **Plugins → Add New → Upload Plugin**
3. Select the zip → **Install** → **Activate**
4. Go to **Settings → OX Alpha** and add your API key(s)

### Manual
1. Copy the `ox-alpha/` folder to `/wp-content/plugins/`
2. Activate from the Plugins menu
3. Configure under **Settings → OX Alpha**

---

## 🔑 API Keys Required

| Key | Required? | Get It From |
|---|---|---|
| OpenAI **or** Claude API key | ✅ Yes (choose one provider) | [platform.openai.com](https://platform.openai.com) / [console.anthropic.com](https://console.anthropic.com) |
| Tavily search key | ⚪ Optional (enables web search) | [tavily.com](https://tavily.com) — free tier available |

---

## 🚀 Usage

**Embed anywhere** with the shortcode:
