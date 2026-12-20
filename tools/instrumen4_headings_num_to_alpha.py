"""One-off: convert leading 1., 2., ... in h5/h6 section titles to a., b., ..."""
import re

path = "resources/views/admin/dinkes/main/perizinan/self-assessment-instrumen4.blade.php"


def n2a(n: int) -> str:
    if 1 <= n <= 26:
        return chr(ord("a") + n - 1)
    return str(n)


def main() -> None:
    with open(path, encoding="utf-8") as f:
        s = f.read()

    def repl(m: re.Match) -> str:
        tag, cls, ws, num_s, rest = m.group(1), m.group(2), m.group(3), m.group(4), m.group(5)
        n = int(num_s)
        letter = n2a(n)
        # rest includes text after the dot (may be empty for "12.")
        body = f"{letter}.{rest}" if rest else f"{letter}."
        return f'<h{tag} class="{cls}">{ws}{body}</h{tag}>'

    pattern = re.compile(
        r'<h([56]) class="(section-(?:title|subtitle)(?: mt-4)?)">(\s*)(\d+)\.(.*?)</h\1>',
        re.DOTALL,
    )
    s2, n = pattern.subn(repl, s)
    print("replacements:", n)

    s2 = s2.replace(
        "<h5 class=\"section-title\">III. Ruang Rawat Pasca Persalinan</h5>",
        "<h5 class=\"section-title\">c. Ruang Rawat Pasca Persalinan</h5>",
    )
    s2 = s2.replace(
        "<h5 class=\"section-title\"> Ruang Persalinan</h5>",
        "<h5 class=\"section-title\">b. Ruang Persalinan</h5>",
    )
    s2 = s2.replace(
        '<h6 class="section-subtitle mt-4"> III.F PENGISIAN ASPAK</h6>',
        '<h6 class="section-subtitle mt-4">ASPAK</h6>',
    )

    with open(path, "w", encoding="utf-8", newline="\n") as f:
        f.write(s2)


if __name__ == "__main__":
    main()
