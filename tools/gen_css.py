import re
root='/home/claude/zaramella-com/'
old=open(root+'zaramella-sovereign/style.css').read()
body=old[old.index('/* =========================================================\n   0. TOKEN'):]
# reveal solo con JavaScript attivo (nell'editor resta tutto visibile)
body=body.replace(".reveal{ opacity:0;",".zb-js .reveal{ opacity:0;").replace(".reveal.is-visible{",".zb-js .reveal.is-visible{")
assert ".zb-js .reveal{ opacity:0;" in body
home=open(root+'zaramella-sovereign/page-templates/homepage-sovereign.php').read()
prod=open(root+'zaramella-sovereign/page-templates/prodotti.php').read()
foot=open(root+'zaramella-sovereign/footer.php').read()
def styles(t):
    return [m.strip() for m in re.findall(r'<style>(.*?)</style>',t,re.S)]
hs=styles(home); ps=styles(prod); fs=styles(foot)
inline="\n\n/* ==== STILI CHE STAVANO DENTRO I MODELLI DEL TEMA PRECEDENTE ==== */\n"
for blk in hs+ps+fs:
    lines=[l.strip() for l in blk.split('\n')]
    inline+="\n".join(lines)+"\n"
header=open('/home/claude/scratch/css_header.css').read()
extra=open('/home/claude/scratch/css_extra.css').read()
open(root+'zaramella-base/style.css','w').write(header+body+inline+extra)
print(len(hs),len(ps),len(fs))
