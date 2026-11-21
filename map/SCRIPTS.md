# 📜 SCRIPTS.md — Block Script Blueprints (Craftland Studio)

> Pattern ref: EVENT chain (On Game Start → Wait → Actions) — verified in editor
> All player-scoped tasks use: Obtain(Index 0..5, Get All Players)

---

## S1 — WELCOME NOTIFY (✅ BUILT)

```
[On Game Start]
  → [Wait for Millisecond: 3000]
  → [Notify Show Tips] ×6:
      Target: Obtain(List: Get All Players, Index: 0..5)
      Content: 'PET HEIST STARTED'
      Color: YELLOW | Duration: 5000
```

## S2 — DAY/NIGHT + EGG WAVE

```
[On Game Start]
  └→ [Wait 240000]                    (4 min DAY)
       → [Notify All: "🌙 NIGHT! Zones locked!"]
       → [Enable Safe Zone: barriers ON] (zone barriers)
       → [Wait 10000]                  (10 sec NIGHT)
       → [Fire Global Event: "WAVE"]
       → [Notify All: "💥 EGG WAVE!"]
       → loop back (Repeat Forever)
```

## S3 — TIME TURBO (night hatch boost)

```
[On Custom Event "NIGHT"]
  → [Repeat 5 ×]:
      [Wait 2000]
      → [All base eggs: remaining_time -60s]
      → if remaining ≤ 0 → [hatch process] → [exp +100]
```

## S4 — EGG OBJECT SCRIPT (1 per zone, copy ×3 eggs per pad)

```
[On Awake]              → [Set Scale: 0]              (hidden)
[On Custom Event "WAVE"]→ [Set Scale: 1]
                        → [Random 1-8: type roll]
                        → [Set Color: type color]        (reveal!)
                        → [Set Var: egg_type]
[On Touch by Player]    → [Set Var: carry_egg=1, zone_no=X]
                        → [Notify: "🥚 [TYPE] egg mila!"]
                        → [Set Scale: 0]              (pad empty)
```

## S5 — HATCH BUTTON (HUD button)

```
[On Button Press: HATCH]
  → if carry_egg = 0 → Notify "Pehle egg le! 😅"
  → else: [Wait: tier hatch time] → [Spawn Pet] 
     (mutation roll: weights 6500/2000/700/400/250/100/50)
  → [Set: carry_egg=0] → [Speed 100%] → [exp +100]
```

## S6 — PET FOLLOW (pet object script)

```
[On Update] (throttle 0.5s)
  → [Move To: owner position − 2 units]
```

## S7 — BASE DEPOSIT + CAPACITY (base zone trigger)

```
[On Player Enter own base + pet following]
  → find empty slot (Floor1 8 → Floor2 → Floor3)
  → place pet (visible) → capacity +1 → board update
  → if capacity = 24 → Notify "👑 MAXIMUM REACHED!"
```

## S8 — INCOME TICK (+EXP)

```
[Every 60000 ms]
  → for each pet: coins += Rarity × Size × Mutation × ZoneBonus
  → exp += 5 × pets
  → base board income update
```

## S9 — SELL MACHINE

```
[On player + pet touch machine]
  → coins += value × 5 (sell price)
  → remove pet (scale-0 slot) → Notify "💰 SOLD!"
```

## S10 — SHOP (NPC/stall)

```
Buttons: 🥚Egg | 🍖Food | 💨Trail | 🏏Danda | 🧪Counter
Egg:   coins ≥ price → spawn egg on carry
Food:  pet level +1 → income +
Trail: unlock + EXP % bonus (10/25/50/100)
Danda: unlock knockback + range upgrade
Counter: Bribe 200c / Chill 500c / Smoke 800c
```

## S11 — SPEED GATES

```
[On Button: SPEED UP]
  → gate check: exp ≥ (Lv2=1000 | Lv3=10000 | Lv4=50000 | Lv5=200000)
  → pass: exp −= cost, speed_lv +1, speed% apply
  → fail: Notify: "EXP kam hai bhai!"
FINAL SPEED = base × shop% × admin_override
```

## S12 — GUARDIAN CHASE (guardian object script, per zone)

```
[On Player Enter zone + carry_egg=1]
  → CHASE ON: [Move To player] every 0.2s (speed zone%)
  → ESCAPE: zone exit / own base / 12s timer → return home + 10s rest
  → [On Touch thief]: egg respawn on pad + coins −5% + thief 3s slow
     (kabhi permanent nahi — sirf "steal cancel")
```

## S13 — STEAL (pet theft, outdoors only)

```
[On Button: STEAL] (target ≤3m + walk_mode=1)
  → [Wait 5000] timer (owner alert: "🚨 CHOR!")
  → complete: pet transfer + [Set: trade_lock=1 (60s)]
  → owner: 15s chase boost (140%)
  → thief deposit apne base = officially his
```

## S14 — DANDA (knockback)

```
[On Button: ATTACK + danda owned]
  → check enemy in 2m
  → HIT: [knockback 25m] + egg DROP (target carry_egg → 0)
  → [Set: danda_cooldown=5s; victim immunity=3s]
  → safe zones: BLOCKED
Upgrades: Basic free 15m | Iron 1000c 20m | Golden 5000c 25m | Celestial 20000c 30m
```

## S15 — FUSION MACHINE

```
[On Enter + 3 same-type pets selected]
  → remove 3 → spawn 1 (rarity UP)
  → mutation bonus +10%
  → Notify: "🧬 FUSED! ✨"
```

## S16 — BASE ASSIGN + NAME (waiting for "On Player Join" test)

```
[On Player Join]
  → own1..own6 loop: first = 0?
     → teleport to SPx, own x = player
     → roof billboards (3) text = "👑 [player name]"
[On Player Quit] → own x = 0, boards = "OPEN 🏠"
Player Join event: search "On Player Join" — editor me exist karta hai ✅
```

## S17 — SPECIAL EGG BANNER

```
[After egg spawn in S4]
  → if type = APEX → [Notify All]: "🔴 APEX EGG — [ZONE]! 🏃"
  → if type = SECRET → [Notify All + GOLD]: "💎 SECRET EGG — [ZONE]! 💰"
```

## S18 — ADMIN SPEED (admin only)

```
Variables: is_admin (UID whitelist check on join), admin_override
[Admin Panel → APPLY]:
  → double CHECK is_admin=1
  → [Set: admin_override = 1.5/2/3] + duration timer
  → timer end / RESET → override = 1
  → log board: time | admin | target | boost | dur
```

## S19 — LEADERBOARD (live income)

```
[Every 3000 ms]
  → all players: income/min calculate
  → sort → top 10 HUD + own rank
```

## S20 — COLLECTION DEX

```
[On: hatch / steal / trade / sell]
  → dex entry status update (❌👁✅💰)
  → new capture → gift coins + exp
  → zone complete → mega gift
  → full dex → "EXPLORER" title + free Celestial Trail
```

---

## Block Search Cheat-Sheet (jo verified mile)

| Kya chahiye | Search keyword |
|---|---|
| Match start | On Game Start |
| Delay | Wait for Millisecond (1000ms = 1s) |
| Broadcast | Notify Show Tips + Obtain + Get All Players |
| Player events | On Player Join / On Player Be Eliminated / On Player Deal Damage |
| Spawn items | Create Item In Scene (items hi hai — egg entity nahi) |
| Phase/round | On Phase Start / On Phase End |
| Frame loop | On Fixed Update (sambhal ke use karo — lag) |
| Object remove | Destroy Target |
| Object freeze | Pause Target |
| Area safe | Enable Safe Zone |
