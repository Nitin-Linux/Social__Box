# 🛠️ BUILD-GUIDE.md — Blank Map se Game tak (Step-by-Step)

> Craftland (mobile/PC) — Customize mode — 2000×2000 map

---

## PHASE 0 — Foundation
- ☐ Ground 2000×2000 (ya default)
- ☐ 4 zone patches (100×40, colors: green/gold/white/dark)
- ☐ Center strip + spawn + 6 base plots (fences + SP1..6 + boards)
- ☐ 4 egg pads (4×0.5×4 glow, zone centers)
- ☐ Variables: coins, exp, speed_lv, my_base, capacity, carry_egg, egg_type, night_active, own1..6, is_admin, admin_override

## PHASE 1 — Core Loop
- ☐ S1 Welcome notify (6 players) ✅ DONE
- ☐ S4 Egg object script (scale 0/1 + touch pickup + type roll)
- ☐ S2 Wave trigger (custom event "WAVE")
- ☐ S5 Hatch button + pet spawn
- ☐ S6 Pet follow

## PHASE 2 — Economy
- ☐ S7 Deposit + capacity (8/16/24 tower)
- ☐ S8 Income (60s tick + formula: Rarity × Size × Mutation × ZoneBonus)
- ☐ S9 Sell machine
- ☐ S10 Shop (eggs/food/trails/danda/counter)
- ☐ S11 Speed gates (EXP: 1k/10k/50k/200k)

## PHASE 3 — Danger
- ☐ 4 Guardian models (chick/scorpion/wolf/dragon)
- ☐ S12 Chase + escape + catch
- ☐ S13 Steal + trade_lock (60s)
- ☐ S14 Danda knockback (25m, cooldown 5s, immunity 3s)

## PHASE 4 — Night System
- ☐ Night timer (4min day / 10s night)
- ☐ Barriers ON/OFF (Enable Safe Zone)
- ☐ S3 Turbo hatch (2s = −1min)
- ☐ Egg wave (4 pads + random type roll + set color reveal)
- ☐ S17 Special egg banner (Apex/Secret)

## PHASE 5 — Meta
- ☐ S16 Base assign + roof name billboards (On Player Join)
- ☐ S19 Leaderboard HUD (3s refresh)
- ☐ S15 Fusion machine (3 same → 1 upgraded)
- ☐ S18 Admin panel (UID whitelist + speed override)
- ☐ S20 Collection dex + capture gifts

## PHASE 6 — Polish + Publish
- ☐ Sounds/effects (rare events only)
- ☐ Object count < 800 | effects < 6 active | ek hi global loop
- ☐ Low-end phone test
- ☐ Publish → map code → dosto ko bhejo! 🚀

---

## Testing Checklist (har phase ke baad)

| Test | Pass = |
|---|---|
| 6 players gire 6 base me | sab alag base me spawn |
| Egg pad pe egg wave | raat khatam = 4 pads pe eggs |
| Pickup | touch = carry + speed slow |
| Hatch | button = pet spawn + follow |
| Deposit | base me pet place + income tick |
| Guardian | egg carry = chase; base = safe |
| Steal | outdoors only + 60s trade lock |
| Danda | 25m knock + egg drop + cooldown |
| Night | barriers + turbo + wave cycle |
| Admin | non-admin ko block |
