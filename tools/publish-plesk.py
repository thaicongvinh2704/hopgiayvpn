"""Publish the reviewed commit and its restricted wp-content tree together."""
import argparse
from pathlib import Path
import subprocess

ROOT = Path(__file__).resolve().parents[1]
BRANCH = "plesk-wp-content"
PATHS = ("mu-plugins", "plugins/vpn-gmail-smtp", "plugins/vpn-live-chat",
         "themes/custom-box-theme")


def git(*args, data=None):
    return subprocess.run(["git", *args], cwd=ROOT, input=data,
                          check=True, stdout=subprocess.PIPE).stdout.strip()


def tree(entries):
    return git("mktree", data=b"".join(
        b"040000 tree " + oid + b"\t" + name.encode("ascii") + b"\n"
        for name, oid in sorted(entries.items())))


def validate(oid):
    files = git("ls-tree", "-rz", oid).rstrip(b"\0").split(b"\0")
    for row in files:
        header, raw = row.split(b"\t", 1)
        name = raw.decode("utf-8")
        if (header.split()[0] not in (b"100644", b"100755")
                or not name.startswith(tuple(d + "/" for d in PATHS))
                or "\\" in name or any(part in ("", "..", ".", ".git")
                                       for part in name.lower().split("/"))
                or name.lower().endswith((".sql", ".zip", ".log", ".pem", ".key",
                                          ".env", ".bak", ".user.ini", "wp-config.php"))
                or name.lower().endswith(("-local.php", "-local-demo.php"))):
            raise SystemExit("Rejected path or mode: " + name)
    return len(files)


def project(source):
    # Reuse immutable tree objects. No working copy, core, third-party plugin or upload.
    parts = {p: git("rev-parse", source + ":wp-content/" + p) for p in PATHS}
    root = {"mu-plugins": parts["mu-plugins"]}
    for group in ("plugins", "themes"):
        root[group] = tree({p.split("/")[1]: oid for p, oid in parts.items()
                            if p.startswith(group + "/")})
    return tree(root)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--push", action="store_true", help="publish HEAD and the filtered tree")
    parser.add_argument("--init", action="store_true", help="first publication only")
    opts = parser.parse_args()
    source = git("rev-parse", "HEAD").decode()
    release = project(source)
    print("Source", source, "release tree", release.decode(), "files", validate(release))
    if not opts.push:
        return
    git("fetch", "--no-tags", "origin", "refs/heads/main")
    base = git("rev-parse", "FETCH_HEAD").decode()
    git("merge-base", "--is-ancestor", base, source)
    ref = "refs/heads/" + BRANCH
    exists = bool(git("ls-remote", "--heads", "origin", ref))
    if exists == opts.init:
        raise SystemExit("Unexpected remote branch state. Check --init and origin.")
    parents = []
    if exists:
        git("fetch", "--no-tags", "origin", ref)
        old = git("rev-parse", "FETCH_HEAD").decode()
        validate(old)
        if git("rev-parse", old + "^{tree}") != project(base):
            raise SystemExit("Remote main and release differ. Review before publishing.")
        parents = ["-p", old]
    outside = git("diff", "--name-only", base, source, "--", ".",
                  *[":(exclude)wp-content/" + d + "/" for d in PATHS])
    if outside:
        print("Source-only changes (not deployed):", outside.decode(errors="replace"))
    commit = git("commit-tree", release.decode(), *parents,
                 "-m", "Publish VPN custom wp-content from " + source).decode()
    # Non-fast-forward and partial updates fail closed. Never force a deployment.
    git("push", "--atomic", "origin", source + ":refs/heads/main", commit + ":" + ref)
    print("Published", commit, "to", BRANCH)


if __name__ == "__main__":
    main()
