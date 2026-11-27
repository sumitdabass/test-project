# GTM + Google Ads runbook: Phase 0 tracking fixes

**For:** Sumit (account owner). No coding needed; everything here is clicks in Google Tag Manager (GTM), Google Analytics 4 (GA4) and Google Ads.
**Written:** 27 Nov 2026. Source: `docs/seo/audits/2026-11-27/ads-landing-pages.md` §4.1 (G1–G8) and `docs/seo/audits/2026-10-14/ads.md` §3.

## Accounts and IDs you will need

| What | ID |
|---|---|
| GTM container | `GTM-5GXCN7Z` (live published version today: **22**) |
| GA4 property / measurement ID | `G-9VS3CTJ8SV` |
| Google Ads account (conversion ID) | `AW-10900888879` (`10900888879`) |
| Ads **form** conversion label | `IVcxCLiB87IbEK-6-c0o` |
| Ads **phone-tap** conversion label | `rtNZCIPY8rIbEK-6-c0o` |
| Old "WCM" website-call label (in an old checklist, March 2026) | `LvVmCJeut7IaEK-6-c0o` |
| Helpline | 98999 91342 (`tel:+919899991342`), Mon–Sat 09:00–19:00 IST |

**About tag names:** the public container file does not include the names you gave the tags, so this runbook identifies each tag by its **type + label/event name**. In GTM → Tags, click a tag to see its label. What the live v22 container does (read from the public file on 27 Nov 2026):

| Tag (type) | Identify it by | Fires on today |
|---|---|---|
| Google Ads Conversion Tracking | label `IVcxCLiB87IbEK-6-c0o` (form) | DOM Ready, Page Path contains `/thank-you.php` |
| Google Ads Conversion Tracking | label `rtNZCIPY8rIbEK-6-c0o` (phone tap) | Custom Event `phone_click` |
| GA4 Event | event name `phone_click` (singular) | Custom Event `phone_click` |
| GA4 Event | event name `phone_clicks` (**plural**) | Link click where Click URL contains `tel` |
| Google tag | `G-9VS3CTJ8SV` | Initialization |
| Conversion Linker | – | All pages |
| Clarity | – | All pages |
| 6 paused tags | 3 × "Google Ads Calls from Website Conversion", 2 × Ads conversion, 1 × user-provided data | nothing (paused) |

## What the website sends to GTM

| dataLayer event | When | Extra values | Live? |
|---|---|---|---|
| `form_submission` | On `/thank-you.php` after a real lead was accepted (today: `?src=submit`). A direct visit, a spam/duplicate rejection or a reload does **not** send it. After the Phase 0 deploy the page sends it exactly once per accepted lead, from a one-shot server flag, even when a double tap lands on `/thank-you.php` without `?src=submit`. | `page_type` = `thank-you` | **Yes, live now** |
| `phone_click` | Every tap on a phone link | – | Yes, live now |
| `cta_call` | Tap on a call button | `cta_src`, `page_path` | Fully tagged only **after the Phase 0 deploy** |
| `cta_enquire` | Tap on an "Enquire" button | `cta_src`, `page_path` | Fully tagged only **after the Phase 0 deploy** |

`cta_src` tells you which button was used: `header`, `hero`, `hero-enquire`, `strip`, `sticky`, `sticky-enquire`, `row`, `sidebar`, `footer`, `untagged` (a phone link with no label). Later, on the Ads landing pages: `lp-hero`, `lp-mid`, `lp-footer`. The site sends these to GTM only. It does not call Google Ads or GA4 directly, so nothing is counted until GTM has a tag for it.

## Order

1. **G1, G2, G3: do now.** No website deploy needed, because `form_submission` is already live.
2. **G7: do now** (Google Ads settings only).
3. **G4: only after the Phase 0 deploy** (`docs/ops/deploy-phase0-fixes.sh --apply` has run and you have checked the live site).
3a. **Right after the Phase 0 deploy: the real-submit check in G1 ("After the Phase 0 deploy, mandatory").** Not optional.
4. **G5: start the check now.** Switch over only when a duration-based call conversion is actually recording.
5. **G8: publish** after each batch (you can publish G1–G3 the same day, and G4 later as a separate version).
6. G6 (enhanced conversions) is **not part of Phase 0**. Do not switch it on yet: the phone number has to be in `+91…` format before it is hashed, and that code change has not been made.

**Before you start:** in GTM, open **Versions** and check that the top "Live" version is **22**. If it is not 22, someone has changed the container since 27 Nov; stop and compare before going further. Do the GTM work in the **Default Workspace** and do not publish until step G8.

How to test in GTM (used in every step): click **Preview** (top right), enter `https://ipu.co.in/`, click **Connect**. A tab opens with the site and Tag Assistant shows the events on the left ("Container Loaded", "DOM Ready", `phone_click`, …). Click an event to see "Tags Fired" and "Tags Not Fired". To test on a phone, use the Tag Assistant link it gives you, or test on the desktop with Chrome DevTools in mobile view.

How to test in GA4: **Admin → DebugView** (shows events from a Preview session within seconds) or **Reports → Realtime** (shows all visitors, about 1 minute behind).

---

## G1. Count a form lead only when a real lead is accepted

Today the form conversion fires on **any** view of `/thank-you.php`: reloads, bookmarks, spam and duplicate rejections all count as leads. Fix it by firing on the `form_submission` event instead.

1. GTM → **Triggers** → **New**.
2. Name: `CE - form_submission`.
3. Trigger Configuration → **Custom Event**.
4. Event name: `form_submission` (all lower case, exactly like this). Leave "Use regex matching" unticked.
5. "This trigger fires on" → **All Custom Events**. **Save**.
6. GTM → **Tags** → open the **Google Ads Conversion Tracking** tag whose Conversion Label is `IVcxCLiB87IbEK-6-c0o`.
7. Check that Conversion ID is `10900888879` and the label is `IVcxCLiB87IbEK-6-c0o`. Do not change either.
8. In **Triggering**, click the existing trigger (the one with "Page Path contains /thank-you.php" on DOM Ready) and click the **minus (–)** to remove it from this tag.
9. Click **+** and add `CE - form_submission`.
10. Optional but recommended: **Advanced Settings → Tag firing options → Once per page**. **Save** the tag.
11. GTM → **Triggers**. Open the old `/thank-you.php` DOM Ready trigger and look at the "Tags" column/count. If **no** tag uses it any more, delete it (three-dot menu → **Delete**). If another tag still uses it, leave the trigger alone and note which tag.
12. If a GA4 Event tag for the form exists (for example `generate_lead` or `form_submit`), move it onto `CE - form_submission` the same way. If none exists, leave it; GA4 already sees the `/thank-you.php` page view.

**Verify (GTM Preview):**
- Visit `https://ipu.co.in/thank-you.php` directly (no `?src=`). Click the "DOM Ready" event, then "Window Loaded": the form conversion tag (`IVcxCLiB87IbEK-6-c0o`) must be under **Tags Not Fired**. There must be **no** `form_submission` event in the left list.
- Visit `https://ipu.co.in/thank-you.php?src=submit`. A `form_submission` event appears on the left; click it: the form conversion tag is under **Tags Fired**, exactly **once**. (After the Phase 0 deploy, typing this address by hand may show no `form_submission`, because the page then only sends it once after a real form submit. That is correct; use the real-form test below instead.)
- Best test (before the deploy): submit the real form on a course page with your own details. You land on `?src=submit`, the tag fires once, and the lead reaches the email and the Sheet. (Delete that test row from the Sheet afterwards.) **Your number is now blocked as a duplicate for 7 days**: a second test with it shows no `form_submission`, which is correct and not a breakage. Keep a second number for the next check.

**After the Phase 0 deploy, mandatory (the deploy script prints this too):** the script's own checks only prove that a direct visit fires nothing; only a real submit proves a real lead still fires.
1. GTM → **Preview** → `https://ipu.co.in/BPIT.php` (any course page) → **Connect**.
2. Submit the enquiry form with a valid mobile number **not used on the site in the last 7 days** (for example a family member's). Not your own number if you tested with it this week.
3. Expect: you land on `/thank-you.php?src=submit`; Tag Assistant shows **one** `form_submission` event, and on it the Ads form tag (`IVcxCLiB87IbEK-6-c0o`) is under **Tags Fired**, exactly **once**; the lead email arrives.
4. Reload the thank-you page: **no** new `form_submission`.
5. Delete the test row from the Sheet. If step 3 shows no `form_submission`, roll back with the command the deploy script printed and tell me.

**Verify (GA4 DebugView):** the `form_submission` event (or your GA4 form event) shows up once for the `?src=submit` visit and not for the direct visit.

## G2. Make sure one lead counts once in Google Ads

1. Google Ads → **Goals** → **Conversions** → **Summary**.
2. Find the form action that uses label `IVcxCLiB87IbEK-6-c0o`: click each "Website" lead action → **Tag setup** → **Use Google Tag Manager** shows its Conversion label.
3. Open that action → **Edit settings**:
   - **Count** → **One**. **Save**.
   - Check it is **Primary** ("Include in account-level conversions" / Goal: Primary).
4. Back on the Summary list, look at the **Source** column for other lead actions. Any action with source **Google Analytics (GA4)** that counts a form, `sign_up`, `thankyou_page_view`, `form_submission`, `generate_lead` or a `/thank-you.php` page view is a **second count of the same lead**. An old March 2026 checklist told you to import `sign_up` and a thank-you page view from GA4, so check this carefully.
   - For each such duplicate: open it → **Edit settings** → set it to **Secondary** (or **Remove** it if no campaign or report needs it). Keep only one Primary form action: the GTM one with label `IVcxCLiB87IbEK-6-c0o`.
5. Do the same check for phone taps: if there is a GA4-imported `phone_click` or `phone_clicks` action **and** the GTM phone-tap action (`rtNZCIPY8rIbEK-6-c0o`), only one may be Primary.

**Verify:** on the Summary page, exactly **one** Primary lead action from a form, counting "One". Under GA4 → **Admin → Events** (key events), `form_submission` may be a key event for GA4 reporting; that is fine as long as it is not also imported as Primary in Ads.

## G3. Stop the double count on every phone tap

Each tap on a phone link fires **two** GA4 events: `phone_click` (correct) and `phone_clicks` (plural, fires on any link whose address contains "tel", including unrelated links such as "hotel"). Turn off the plural one.

0. **Check first:** Google Ads → **Goals** → **Conversions** → **Summary**. Is there an action with source **Google Analytics (GA4)** that imports `phone_clicks` (plural)? If it is **Primary** (campaigns bid on it), first make sure the GTM phone-tap action (label `rtNZCIPY8rIbEK-6-c0o`) is **Primary** (open it → **Edit settings**), then set the `phone_clicks` import to **Secondary**. Only then pause the tag below; otherwise the campaigns lose their call signal overnight.
1. GTM → **Tags** → open the **GA4 Event** tag with Event Name `phone_clicks` (plural).
2. Three-dot menu (top right of the tag, or right-click in the tag list) → **Pause**. Pausing (not deleting) means you can undo it.
3. Do **not** touch the GA4 Event tag `phone_click` (singular) or the Ads tag `rtNZCIPY8rIbEK-6-c0o`.
4. GA4 → **Admin → Events**: if `phone_clicks` is marked as a key event, switch the key-event toggle **off**. `phone_click` stays.

**Verify (GTM Preview):** tap the "Call" button in the header or sticky bar. You get one `phone_click` event: on it, the GA4 `phone_click` tag and the Ads phone tag fired once each. On the "Link Click" event, the `phone_clicks` tag must **not** be in Tags Fired (paused tags are not listed). **GA4 DebugView:** one `phone_click`, no `phone_clicks`.

## G4. Record which button people use (after the Phase 0 deploy)

**Wait until** `docs/ops/deploy-phase0-fixes.sh` has run and the live site works. Before then most buttons are unlabelled and the data would be misleading.

These events are for **analysis only**. Do **not** make them Google Ads conversions or GA4 key events: the call tap is already counted by `phone_click`.

**A. Variable**
1. GTM → **Variables** → User-Defined Variables → **New**.
2. Name: `DLV - cta_src`. Type: **Data Layer Variable**. Data Layer Variable Name: `cta_src`. Version 2. **Save**.
3. (Optional) Same again for `DLV - page_path` with name `page_path`. GA4 already records the page, so you can skip this.

**B. Triggers**
4. **Triggers** → **New** → name `CE - cta_call` → **Custom Event**, event name `cta_call`, All Custom Events → **Save**.
5. **Triggers** → **New** → name `CE - cta_enquire` → **Custom Event**, event name `cta_enquire`, All Custom Events → **Save**.

**C. GA4 tags**
6. **Tags** → **New** → name `GA4 - cta_call`. Type **Google Analytics → Google Analytics: GA4 Event**.
   - Measurement ID: `G-9VS3CTJ8SV` (same as the existing `phone_click` GA4 tag).
   - Event Name: `cta_call`.
   - Event Parameters → **Add parameter**: Name `cta_src`, Value `{{DLV - cta_src}}` (click the brick icon to pick it).
   - Triggering: `CE - cta_call`. **Save**.
7. Repeat for `GA4 - cta_enquire`: Event Name `cta_enquire`, same `cta_src` parameter, trigger `CE - cta_enquire`. **Save**.

**D. GA4 custom dimension** (so `cta_src` appears in reports)
8. GA4 → **Admin** → (Property) **Data display → Custom definitions** → **Create custom dimension**.
9. Dimension name: `CTA source`. Scope: **Event**. Event parameter: `cta_src`. **Save**. It only collects data from this moment on (no back-fill).

**Verify (GTM Preview):**
- On a course page tap the sticky **Call** button: the left list shows `phone_click` **and** `cta_call`. On `cta_call`: `GA4 - cta_call` fired; on the **Variables** tab, `DLV - cta_src` = `sticky`. The Ads phone tag fires only on `phone_click`, so still once per tap.
- Tap the sticky **Enquire** button: `cta_enquire` with `cta_src` = `sticky-enquire`, `GA4 - cta_enquire` fired, no Ads tag fired.
- Tap a header/hero/footer call link: `cta_src` = `header` / `hero` / `footer`. A phone link without a label shows `untagged`.

**Verify (GA4):** DebugView shows `cta_call` with parameter `cta_src`. After 24–48 hours: **Reports → Engagement → Events → cta_call**, add the "CTA source" dimension.

## G5. Count real calls, not just taps

A tap on the phone number is not a call: people tap by accident, tap twice, or hang up. The aim is a conversion for **calls that last at least 30 seconds**. Work down this list and stop at the first option that works.

### Option 1 (preferred): Google forwarding number, 30-second minimum

1. Google Ads → **Goals** → **Conversions** → **Summary** → **+ New conversion action**.
2. Choose **Phone calls** → **Calls to a phone number on your website**.
3. **Availability check:** if Google lets you continue and set it up, forwarding numbers are available for this account. If you get a message that call reporting / Google forwarding numbers are **not available in India** (or the option is greyed out), stop here and go to Option 2. Do not create anything else.
4. If available:
   - Name: `Website call 30s+`. Category: **Phone call lead**.
   - **Call length**: **30 seconds**.
   - Count: **One**. Attribution: Data-driven (default). Save.
   - Phone number on the site: `98999 91342`, country India.
5. **Before un-pausing anything:** open the phone-tap action (label `rtNZCIPY8rIbEK-6-c0o`) → **Edit settings** → set it to **Secondary**, and make sure the new `Website call 30s+` action is **Primary**. Doing it in this order means there is never a moment when one call counts twice as Primary (tap + 30 s call). The tap action keeps reporting but stops steering bids. Expect fewer Primary conversions for the few days until the call action records; that is expected.
6. In GTM, there are already three **paused** "Google Ads Calls from Website Conversion" tags. Open each and compare its Conversion ID/label with the new action's tag details (Tag setup → Use Google Tag Manager). Update **one** of them to the new label and phone number (`9899991342`, country `IN`), un-pause it (three-dot menu → **Unpause**), trigger **All Pages**. Leave the other two paused.
7. Also check **Ads → Assets → Calls**: a call asset in your Search ads can use **call reporting** with the same 30 s minimum ("Calls from ads"). That is allowed (it is Search, not Display).
8. Watch the action until it shows **"Recording conversions"** (usually within a few days). If it has not recorded anything after 7 days, set the phone-tap action back to **Primary** and go to Option 2.

**Verify:** GTM Preview, the un-paused call tag fires on page load. On the live site (outside Preview) on a phone you arrived at through an ad click, the phone number on the page should show a Google forwarding number (that only happens for ad visitors). Check that **every** format on the page is replaced (`9899991342`, `98999 91342`, `+91-9899991342`); a format left unreplaced sends calls that are never counted. In Ads, the action status moves from "Unverified" to "Recording conversions".

### Option 2: the existing WCM call tracking

The site's earlier setup used Google "website call metrics" (WCM, label `LvVmCJeut7IaEK-6-c0o`), which is exactly the paused call tags in GTM.
1. Google Ads → **Goals → Conversions → Summary**: is there an action with source **Calls from website** (or label `LvVmCJeut7IaEK-6-c0o`)? Open it.
2. Does it show call **duration** and the page the call came from (Ads → Campaigns → **Reports** → predefined reports → **Call details**)? If yes, set its call length to **30 seconds**, Count **One**, do Option 1 step 5 (tap action to Secondary) first, then un-pause the matching GTM tag as in Option 1 step 6.
3. If the account has no such reports, or it is the same forwarding-number feature that is not available in India, go to Option 3.

### Option 3 (fallback): count taps once and check them against your phone weekly

1. Phone-tap action (`rtNZCIPY8rIbEK-6-c0o`) → **Edit settings** → Count **One** (one per ad click, not every tap). It stays **Primary** because there is no better call signal.
2. Every Monday, fill a Google Sheet (a new one of your own; do not use Sonam's or Nikhil's sheets) with one row per day:

| Date | Ads phone-tap conversions (Ads: Goals → Conversions, by day) | GA4 `phone_click` (GA4: Reports → Events) | Calls received on helpline handset (call log, Mon–Sat 9–7) | Calls ≥ 30 s (call log) | New callers (not existing students) | Ratio: calls ≥ 30 s ÷ Ads taps | Notes |
|---|---|---|---|---|---|---|---|
| 2026-12-01 | 14 | 19 | 22 | 15 | 11 | 1.07 | |

   - Ratio formula (column G): `=IFERROR(E2/B2,"")`.
   - Read it as: if the ratio stays roughly steady from week to week, tap counts are a usable stand-in for real calls. If taps rise while real calls do not, the ads are buying accidental taps; tell me and we will review keywords and the call button placement.
3. Re-check Option 1 every three months; Google adds countries.

## G6. Enhanced conversions: not now

Leave "Include user-provided data" **off** on the Ads tags and keep the user-data tag paused. It needs a code change first (phone in `+91…` format before hashing). A later phase will ask you to switch it on.

That code change is Phase 1 Task 7b. Once it is deployed, follow **"G6 enhanced conversions (after Task 7b is live)"** at the end of this runbook.

## G7. Google Ads account hygiene (do now)

1. **Auto-tagging:** Ads → **Admin** (gear) → **Account settings** → **Auto-tagging** → tick **Tag the URL that people click through from my ad** → Save.
2. **Final URL suffix** (account level, same page → **Tracking**): `utm_source=google&utm_medium=cpc&utm_campaign={campaignid}&utm_term={keyword}&utm_content={adgroupid}` → Save. Leave the "Tracking template" empty.
3. **Networks**, for **each** campaign: Campaigns → select the campaign → **Settings** → **Networks**:
   - **Google Search Partners**: **untick**.
   - **Google Display Network**: **untick** (this is the "Display expansion" option).
   - Save. Never create Display or Remarketing campaigns; this account is Search Network only.
4. **Locations**, for each campaign: Settings → **Locations** → target **India** (or your chosen Indian cities/states) → **Location options** → Target: **Presence: People in or regularly in your targeted locations** (not "Presence or interest") → Save.
5. Final URLs should use `https://ipu.co.in/...` (no `www`).

**Verify:** Settings column view of the Campaigns list shows Networks = "Google Search" only. Click your own ad once (or open a final URL with `?gclid=TEST`): in GTM Preview, the "Conversion Linker" tag fires on the first page and the address bar keeps `gclid` and the `utm_` values.

## G8. Publish, and keep version 22 for rollback

1. GTM → **Submit** (top right).
2. **Publish and Create Version**. Version name: `v23 Phase 0: form_submission trigger, phone_clicks paused` (later batch: `Phase 0: cta_call/cta_enquire + cta_src`). Description: list the steps you did (for example "G1 form conversion on CE form_submission; old thank-you DOM Ready trigger removed. G3 GA4 phone_clicks paused.").
3. **Publish**.
4. Do **not** delete any old versions. Version 22 is the rollback point.

**Verify:** close Preview, open `https://ipu.co.in/thank-you.php` in a private window, wait 1–2 minutes, then GTM → **Versions** shows the new version as **Live**. Repeat the G1 direct-visit check with **Tag Assistant** (tagassistant.google.com → Add domain → `https://ipu.co.in/thank-you.php`): no Ads conversion fires. In Google Ads the form action keeps recording conversions over the next 1–3 days (only from real leads now, so fewer than before; that is the point).

## Rollback

If leads stop being counted, tags break or anything looks wrong after publishing:
1. GTM → **Versions** → find **Version 22** → three-dot menu → **Publish**. The site is back to the old tracking within minutes. Your new triggers and tags stay in the workspace, so you can fix them and publish again.
2. If you changed Google Ads settings (Count One, Primary/Secondary), these are separate from GTM. Change them back under Goals → Conversions → the action → Edit settings, if needed.
3. GA4 custom dimensions do not need a rollback; an unused dimension is harmless (you can archive it under Custom definitions).

## Quick checklist

- [ ] Versions: Live = 22 before starting
- [ ] G1 `CE - form_submission` trigger; form conversion moved; old thank-you trigger removed; direct `/thank-you.php` fires nothing
- [ ] G2 Ads form action Count One, only one Primary lead action, no GA4 duplicate import
- [ ] G3 GA4 `phone_clicks` paused; not a key event
- [ ] G7 auto-tagging, URL suffix, Search Partners + Display off, Presence India
- [ ] G8 publish v23 with note
- [ ] (after Phase 0 deploy) G4 `cta_src` variable, `cta_call` / `cta_enquire` triggers and GA4 tags, custom dimension; publish
- [ ] (right after Phase 0 deploy) G1 real-submit check with a number not used in 7 days: one `form_submission`, Ads form tag once
- [ ] G3 checked whether Ads imports `phone_clicks` as Primary before pausing
- [ ] G5 call option chosen: 1 / 2 / 3; tel-tap set to Secondary BEFORE the call tag is un-paused

## G6 enhanced conversions (after Task 7b is live)

**When:** only after the Phase 1 deploy that ships Task 7b is live. Check first: open `https://ipu.co.in/assets/js/app.js?v=20261129` and search the page for `Lead attribution`. If it is not there, stop.

**What the website now sends.** On `/thank-you.php`, after a real lead only, the `form_submission` push carries one extra value, `enhanced_conversion_user_data`, an object with up to two keys:

| Key | Value |
|---|---|
| `sha256_phone_number` | SHA-256 of the phone in E.164 format, `+91` + 10 digits (for example `+919876543210`) |
| `sha256_email_address` | SHA-256 of the email, trimmed and lower-cased (only when the visitor gave one) |

The hashing is done on the server, so the page never contains the plain phone or email. The same object is also sent in a separate `enhanced_conversion` event right after, for the paused user-provided-data tag. You do not need that event.

**Steps (GTM):**
1. **Variables → New → Data Layer Variable.** Name: `DLV - enhanced_conversion_user_data`. Data Layer Variable Name: `enhanced_conversion_user_data`. Version 2. Save.
2. **Variables → New → User-Provided Data.** Name: `UPD - lead`. Type: **Code**. In the Code field, pick a **Custom JavaScript** variable you create with this content (name it `CJS - UPD lead`):
   ```
   function () { return {{DLV - enhanced_conversion_user_data}} || undefined; }
   ```
   Save. (Use **Code**, not "Manual configuration": the values are already hashed, and the keys `sha256_phone_number` / `sha256_email_address` are the names Google expects for pre-hashed data.)
3. **Tags →** the Google Ads Conversion Tracking tag with label `IVcxCLiB87IbEK-6-c0o` (the form conversion, firing on `CE - form_submission` since G1) → tick **Include user-provided data from your website** → choose `UPD - lead` → Save.
4. Leave the old paused "user-provided data" tag paused. Do not un-pause it.
5. **Google Ads → Goals → Settings → Enhanced conversions for web**: turn it **on**, method **Google Tag Manager**, accept the customer data terms.
6. Publish (see G8). Version name: `Phase 1: enhanced conversions on form lead`.

**Verify:**
1. GTM **Preview** on `https://ipu.co.in/BPIT.php`, submit the form with a real number that has not been used in the last 7 days (the site blocks repeats).
2. On the thank-you page, click the `form_submission` event in Tag Assistant → **Variables**: `DLV - enhanced_conversion_user_data` shows an object with `sha256_phone_number` (64 hex characters). No plain phone number anywhere.
3. Same event → **Tags Fired**: the form conversion tag fired once. Click it: "User-provided data" is listed.
4. Optional cross-check on your laptop: `printf '+91XXXXXXXXXX' | shasum -a 256` (your test number) gives the same 64 characters.
5. Google Ads → Goals → Conversions → the form action → **Diagnostics** tab: within 2–3 days it should say enhanced conversions are recording. "No user data" means step 3 is wrong; "Formatting issues" means tell me.

**Rollback:** untick "Include user-provided data" on the tag and publish. Leads keep counting as before.

### Lead Sheet: new columns (owner check)

Every lead posted to the Google Sheet (the Apps Script web app that `sendemail.php` and `include/form-handler.php` call) now carries five extra keys: `gclid`, `utm_source`, `utm_medium`, `utm_campaign`, `utm_term` (empty when unknown). The lead email shows them as `GCLID:` and `UTM:` lines when present.

Please open the Apps Script (Sheet → **Extensions → Apps Script**) and check how it writes a row:
- If it writes fixed keys (for example `data.name`, `data.phone`, …), the new keys are **ignored**: nothing breaks, but you will not see them in the Sheet. Add five columns with those headers and add `data.gclid`, `data.utm_source`, `data.utm_medium`, `data.utm_campaign`, `data.utm_term` to the row it appends, then **Deploy → Manage deployments → Edit → New version** (keep the same URL).
- If it loops over all keys, they will be **appended** as new columns automatically; just check the header row.

Either way, leads keep arriving; this only decides whether the attribution columns are visible. With `gclid` in the Sheet you can later compare lander leads with organic leads, and upload offline conversions if you want to.
