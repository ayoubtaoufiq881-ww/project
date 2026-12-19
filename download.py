import os, urllib.request

FILES = {
 "think-python.pdf": "https://greenteapress.com/thinkpython2/thinkpython2.pdf",
 "mml.pdf": "https://mml-book.github.io/book/mml-book.pdf",
 "islr.pdf": "https://hastie.su.domains/ISLR2/ISLRv2_website.pdf",
 "think-stats.pdf": "https://greenteapress.com/thinkstats2/thinkstats2.pdf",
 "think-dsp.pdf": "https://greenteapress.com/thinkdsp/thinkdsp.pdf",
 "think-bayes.pdf": "https://greenteapress.com/thinkbayes/thinkbayes.pdf",
 "principles-economics.pdf": "https://assets.openstax.org/oscms-prodcms/media/documents/principles-economics-3e_-_WEB.pdf",
 "principles-management.pdf": "https://assets.openstax.org/oscms-prodcms/media/documents/principles-management_-_WEB.pdf",
}

os.makedirs("pdfs", exist_ok=True)
for name, url in FILES.items():
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
        with urllib.request.urlopen(req, timeout=60) as r, open(f"pdfs/{name}", "wb") as f:
            f.write(r.read())
        print("OK  ", name)
    except Exception as e:
        print("FAIL", name, "->", e, "| download manually from the 'source' page")