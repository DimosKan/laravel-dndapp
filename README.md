# dndapp

dndapp is a powerful and flexible web application, built in Laravel, designed to run and manage **Dungeons & Dragons 5e** campaigns online.

This is designed for **Dungeon Masters** and **Players** alike: a toolset to organize campaigns, interact with players, and do AI-assisted storytelling-all in one place.

---

## Features

### Campaign & Room System
- Create **multiple campaigns (rooms)**; each can have its own configuration and setting.
- Each room has its own grid, player list, and setup of a world.
- Room creators are automatically the **administrators (DMs)** of that campaign.
- Invite other registered users via email — invitations appear right in their lobby.


### Roles & Permissions
- **DMs** can administrate the game world, players, maps and events.
- **Moderators** can be appointed to share certain DM privileges.
- **Players** are able to manage their own character sheets, view maps and interact with the campaign through rolling dice.

---

## DM Tools

### Game Control
- Set and manage **turn order**.
- Freely move **player and monster tokens** on a map grid.
- Add **monsters directly** from the [D&D 5e API](https://www.dnd5eapi.co/) and inspect their stats on a dedicated info page.
- Change the **background image** of the grid — upload your own maps!
- Adjust **game time**, weather, and day conditions dynamically.
- View **online members** in real time.

### AI-Assisted Worldbuilding
- Generate **city descriptions**, **NPC backgrounds**, and **player backstories** with the help of AI.
- Create and edit custom **random event lists** that output events with a single click.

---

## Player Experience

- Each player has their **own unique character sheet** for stats, abilities, inventory, and more.
- Players can:
  - View the shared map/grid.
  - See **all players’ positions**.
  - **Roll dice** (with automatic history logging for transparency).
  - View **campaign-specific events** and story descriptions.
- A personal and interactive **lobby** to manage invitations and campaigns.

---

## Architecture & Design

- Designed for modular growth — currently being refactored into a **View–Controller–Service–Repository** architecture.
- Planned support for **RabbitMQ** or **Redis** queues for more efficient 
- Built for extensibility — future goals include allowing **players to move their own pawns** on the grid.

---

## Roadmap

| Feature | Status |
|----------|---------|
| RabbitMQ support | Planned |
| Migrate to View–Controller–Service–Repository pattern | In progress |
| Player-controlled pawn movement | Planned |
| Real-time map sync improvements | Researching |
| Planning to migrate bootstrap to tailwind CSS |  Researching |

---

## Tech Stack

- **Frontend:** Server-side rendered Blade templates (Blade view engine served via Node.js)
- **Backend:** Laravel
- **Database:** MySQL 
- **API Integration:** D&D 5e API  
- **AI Assistance:** OpenAI

---

## Getting Started

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/dndapp.git
cd dndapp
