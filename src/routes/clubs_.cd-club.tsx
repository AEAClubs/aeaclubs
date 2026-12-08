import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Disc, Mail, Users } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/cd-club")({
  head: () => ({
    meta: [
      { title: `CD Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "A members' CD lending library with over 1,700 titles.",
      },
    ],
  }),
  component: CdClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: Disc,
    title: "1,700+ titles",
    body: "A lending library spanning every genre, built one disc at a time by the members who borrow from it.",
  },
  {
    icon: Users,
    title: "Member-picked",
    body: "Each year, every member gets to choose at least one disc to add to the collection.",
  },
];

function CdClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#1a1240] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-fuchsia-300">
            ATC
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">CD Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            A members' lending library of compact discs, over 1,700 titles strong.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-2">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div
              key={title}
              className="rounded-2xl border border-fuchsia-900/10 bg-fuchsia-50/60 p-7"
            >
              <Icon className="size-7 text-fuchsia-700" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Runs a lending library of compact discs — over 1,700 titles — available to members a
              few at a time for a few weeks. The only club expense is buying compact discs, which
              the members themselves choose. Each year every member can pick at least one disc to
              add, so the collection spans many genres and tastes.
            </p>
          </div>

          <div className="rounded-2xl bg-[#1a1240] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-fuchsia-300">
              Officers
            </h3>
            {officers.length > 0 ? (
              <dl className="mt-2">
                {officers.map(([role, name]) => (
                  <div key={`${role}-${name}`} className="border-b border-white/15 py-2">
                    <dt className="text-xs text-white/60">{role}</dt>
                    <dd className="font-semibold">{name}</dd>
                  </div>
                ))}
              </dl>
            ) : (
              <p className="mt-2 text-white/70">No officers listed yet.</p>
            )}

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-fuchsia-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in CD Club",
                `Hi,\n\nI'd like to learn more about CD Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-fuchsia-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#1a1240] transition-colors hover:bg-fuchsia-200"
            >
              <Mail className="size-4" aria-hidden />
              Connect
            </a>
          </div>
        </div>
      </section>
    </main>
  );
}
