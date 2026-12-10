# 🐾 PET HEIST X — Full Game Design Document (GDD)

> Free Fire Craftland custom mode — Adopt Me (pets/trade) × Steal a Brainrot (steal combat)
> Creator: (your name) | Version: 1.0

---

## 1. Core Concept

- 6 players, 6 bases (pillars + double roof towers, name billboard on top)
- Collect/hatch pets from eggs, grow them, earn income
- Pets stolen outdoors (base = 100% safe zone)
- Day/Night cycle: Night = zone lockdown + turbo hatch + egg wave after
- Trading at plaza + fusion machine
- Admin-only speed control panel
- Live income leaderboard

## 2. Zones (all same size 100×40, difficulty by egg type + guardian speed)

| Zone # | Name | Guardian | Egg Focus |
|---|---|---|---|
| 1 | 🟢 Meadow | Chick Hen (100%) | Common-heavy |
| 2 | 🟡 Desert | Giant Scorpion (125%) | Moderate, 10% coin cut on catch |
| 3 | ❄️ Arctic | Frost Wolf (135%) | Fast eggs, slippery floor |
| 4 | 🌋 Lava | Lava Dragon (145%) | Egg spam zone, HP drain |

- Egg Spawn: 1 glowing pad per zone (fixed place) — eggs sit on pad, random TYPE rolled each wave (8 types per zone), scale trick: scale-0 = hidden/collected, scale-1 = shown on wave

## 3. Eggs

- 8 egg types + 1 secret per zone
- Tiers: Common / Rare / Legendary / Mythic / Apex / Secret (Secret: night only)
- Random size: small(Hardly 20%) / normal(50%) / big(20%) / MEGA(10%) — carry speed penalty -30% / MEGA -45%

## 4. Mutations (weights out of 10000)

| Mutation | Weight | Value |
|---|---|---|
| Normal | 6500 | 1x |
| Golden | 2000 | 3x |
| Wet (Zone 2+) | 700 | 4x |
| Burnt (Zone 4) | 400 | 6x |
| Shocked | 250 | 10x |
| Rainbow | 100 | 25x |
| Celestial | 50 | 100x |

## 5. Income Formula

```
PET INCOME = Rarity Base × Size × Mutation × Zone Bonus
Rarity:  Common 10 | Rare 30 | Legendary 100 | Mythic 300 | Apex 750 | Secret 2500
Size:    0.8 / 1.0 / 1.5 / 3.0
Mutation: see section 4
Zone bonus: Z1 1.0 | Z2 1.25 | Z3 1.5 | Z4 2.0
```

## 6. Base Tower Progression

- Building 1 (free): 8 places (capacity 8)
- Upgrades: Building 2 unlock 5000c (+1 place each upgrade, +2500c steps) → 16
- Building 3 unlock 25000c (+5000c steps) → 24 = "MAXIMUM REACHED 👑"
- Player name shows on EVERY roof billboard; base board shows: name / pets X/24 / income /min

## 7. Day / Night Cycle

```
DAY = 4 min (hunt + steal)
NIGHT = 10 sec:
  - Zone barriers ON (nobody enters zones)
  - All players auto-teleport to safe zone
  - Base eggs TURBO: every 2s = -60s hatch time (5 min cut per night)
  - Egg type rolls happen hidden
NIGHT END = EGG WAVE:
  - Barriers OFF → eggs visible on all 4 pads simultaneously
  - Apex/Secret spawns → TOP BANNER: "💎 SECRET EGG — [ZONE]!" + location
```

## 8. Combat

- **Steal button:** target within 3m, pet in walk mode only, 5s timer, owner alerted + 15s chase boost, thief deposit at own base
- **Trade lock:** stolen pet = 60s trade lock (anti-fence)
- **Danda (bat):** hit = 25m knockback + egg drop, cooldown 5s, 3s hit immunity, disabled in safe zones; upgrades: Iron/Golden/Celestial
- **Counter items:** Bribe 200c (15s), Chill Pill 500c (2 min off), Smoke Bomb 800c (instant escape, 2 per match)

## 9. Economy

- Coins from: pet income, selling, capture gifts, zone-complete rewards
- Shop: Eggs / Food / Trails / Danda / Counter items
- Trails: Basic 500c → Fire 2k (+10% EXP) → Electric 5k (+25%) → Rainbow 15k (+50%) → Celestial 50k (+100%)
- Speed EXP gates: Lv2 = 1,000 | Lv3 = 10,000 | Lv4 = 50,000 | Lv5 = 200,000 (max 160%)
- NPC Bank: sell at value, buyback +10% margin (coin sink)
- Capture gifts: C=100c R=500 L=2000 M=5000 A=15000 S=50000 (+10% as EXP)
- Zone complete: Z1=5k+1kEXP | Z2=10k+2.5k | Z3=25k+5k | all = free Celestial Trail

## 10. Lobby / Leaderboard

- Start screen: live income leaderboard (refresh 3s, top 10 + own rank)
- Start mode: admin START button + auto options
- Admin panel (UID whitelist only): player list → speed override (1x/1.5x/2x/3x) + duration (60s/5min/perm) + RESET + log board
- Admin boost formula: FINAL SPEED = base × shop × admin_override (multiply)

## 11. Collection Dex

- Tabs: Pets (by zone) / Mutations / Guardians / Eggs
- Status: ❌ unseen | 👁 seen | ✅ owned | 💰 sold
- Zone complete + full dex = rewards + "EXPLORER" title
- Bonus tab: Danda knockouts counter

## 12. Session System (15-Minute Matches + Persistent Progress)

```
0:00   Match start (fresh egg wave)
0-14   Day/Night cycles (~3.5 cycles)
13:00  WARNING: "2 MIN BACHE — pets base me rakho!"
14:00  FINAL WAVE + double income minute (climax 💰)
15:00  MATCH END → SAVE → new match auto-start
```

### Persistence (Player Cloud Storage)

| Data | Save? |
|---|---|
| Pets + levels + mutations | ✅ PERMANENT (kabhi reset nahi) |
| Coins | ✅ PERMANENT |
| Base tower upgrades (capacity) | ✅ PERMANENT |
| Trails + Speed Lv + EXP | ✅ PERMANENT |
| Collection Dex + badges | ✅ PERMANENT |
| Zone eggs | ❌ Reset har match (fresh wave) |
| Stolen pets | ⚠️ Match-scoped — end pe owner ko wapas |

- Permanent transfer sirf TRADE/Bank se (consent-based)
- Save trigger: On Phase End / Match End → Save Variable → Player Cloud Storage
- Load trigger: On Game Start → Load Variable

## 13. Build Order (mailed from blank map)

1. Ground + zones (100×40 patches) + center strip + 6 base plots
2. Core loop: egg pickup → hatch → deposit → income
3. Night cycle + wave + turbo
4. Guardians (patrol + chase + catch)
5. Economy: sell machine + shop + trails + speed gates
6. Steal + danda + counter items
7. Collection dex + base boards + roof names
8. Lobby + leaderboard + admin panel
9. Fusion machine (3 same pets → 1 upgraded: +10% mutation chance)
10. Polish (effects on rare events only, <800 objects, 1 global loop) → Publish

## 14. Performance Rules

- Max 800–1500 objects
- ONE global loop script (merge timers)
- Effects only on rare events (Legendary+)
- Test on low-end phone before publish
