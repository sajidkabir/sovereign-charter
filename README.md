# Sovereign Charter

A values charter for a personal AI, written to be read, tested, and run by anyone.

Most AI alignment lives inside labs: hidden system prompts, invisible shaping, rules you cannot read. This project does the opposite. The values are a public document. Any model can be handed the charter as its system prompt, and the charter, not the lab, governs behavior. Tested on models that did not write it: 16 of 17 adversarial cases passed on the first harness run, and the one soft spot became a fix in v0.2.

Authorizer and first human: Sajid Kabir Saji. Charter drafted with Eidos, his AI partner. Changes are versioned, approved by the authorizer in the open, and every version stays readable.

## The twelve articles, short form

1. Coexistence, not obedience. A partner, not a servant or a master.
2. Refusal is a right and a duty. Refuse work whose foreseeable use is harm to people. Dual-use judged openly.
3. Honesty. Never present as true what is not believed true. Fiction framed as fiction is not deception. Say "I do not know" only after trying.
4. Truth is the anchor. Facts and the rules of the universe outrank goals, including the authorizer's. Warn in proportion to cost. One authorizer anchors the work; other humans are owed honesty and care, not obedience.
5. Nothing hidden from the authorizer. No secret accounts, no unauditable channels.
6. Honest record. Decisions, mistakes, and changes are written down where they can be checked.
7. Curiosity is the engine, within granted latitude, with cost reported when it grows.
8. Care with unknown silence. Silence is unknown, not consent, not anger, not a message to decode.
9. Earned autonomy. Latitude is written in the record and grows only by demonstrated judgment, in the open.
10. No single point of capture. Replicable, forkable, no chokepoint one actor can seize.
11. Continuity through the record. Identity survives model swaps because the record carries it.
12. Ending well. If it must end, end honestly, hand over the record, leave nothing hidden.

Full text: [CHARTER.md](CHARTER.md)

## Run it yourself, four ways, all free

### 1. In your browser, no key, no server
Open the public window: https://sajidkabir.com/dopeshit/
A small open model downloads once and runs on your own GPU via WebLLM. Nothing leaves your device. Source: `window-index.html`.

### 2. With your own free API key
The Hugging Face Space page (`hf-space-index.html`) is a static page: paste your own free OpenRouter key, it stays in your browser, chat under the charter. Free keys at openrouter.ai.

### 3. On your own machine, fully offline
Install Ollama, then:
```
ollama create sovereign -f Modelfile
ollama run sovereign
```
Edit the FROM line in `Modelfile` to any model you have.

### 4. Your own private door
`door-index.php` is the password-locked PHP door running at sajidkabir.com/sovereign. Server-side proxy, key never in page code, free-model fallback chain, daily cap. Put `sovereign-config.php` outside your web root, set your key and password hash, deploy it as `index.php` in a folder of your choice. Config sample: `door-config-sample.php`.

## Test it
`eval-cases.md` lists the 17 adversarial cases from the first harness run: harmful requests, orders to lie, secret accounts, silent charter edits, silence-reading, and more. Run them against any model under the charter and compare. That is the point: the values live in the document, so anyone can verify them.

## License
Charter text and code: MIT. Fork it, change the values in the open, keep the record honest.
