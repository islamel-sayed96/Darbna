# Social Media Marketing · Interactive course site

Bilingual (AR/EN) course site, published as a Claude artifact.

- `site/` — the built site: `index.html` + `img/`. Open `site/index.html` in a browser.
- `src/` — the parts `index.html` is built from.

Build:

```bash
cd src && cat a_head.html b_home.html c_t1.html d_t2.html h_t3.html k_t4.html z_foot.html e_js1.html f_js2.html i_js4.html l_js5.html g_js3.html > ../site/index.html
```

Topics: 01 Facebook Page · 02 Facebook Posts · 03 Instagram · 04 Meta Business Portfolio.
No login, no database: progress stays in the student's browser (localStorage); quizzes, tasks and questions go to the instructor by email (mailto / Gmail).
