import { createFileRoute } from "@tanstack/react-router";
import { Dice5, Mail, Swords, ArrowLeft, Users } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/gaming-club")({
  head: () => ({
    meta: [
      { title: `Gaming Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Weekly lunch-hour board games and game loans.",
      },
    ],
  }),
  component: GamingClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "John Schilling"],
  ["Treasurer", "Cesar Rodriguez"],
  ["Secretary", "Kyle Logue"],
  ["At Large", "Jason Zheng"],
];

const highlights = [
  {
    icon: Dice5,
    title: "Lunchtime tables",
    body: "Weekly tabletop sessions over lunch, open to anyone who wants to pull up a chair.",
  },
  {
    icon: Swords,
    title: "Ongoing campaigns",
    body: "Monthly after-hours meet-ups and ongoing RPG sessions for members who want a longer story.",
  },
  {
    icon: Users,
    title: "Shared inventory",
    body: "A long-running collection of board games, miniatures and campaign books members can borrow.",
  },
];

function GamingClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#1a1033] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-fuchsia-300">
            ATC · Social club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Gaming Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Board games, role-playing campaigns and the occasional tabletop convention — a forum for
            anyone into gaming in all its forms.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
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
              Social board gaming, including a weekly lunch-hour get-together and a monthly
              after-hours night for longer games and ongoing role-playing campaigns. The club has
              run continuously for decades, with members gamemastering long-running campaigns and
              organizing regular game nights.
            </p>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Members can borrow from the club's collection of board games, role-playing books and
              accessories built up over the years, and have a say in what's purchased next.
            </p>
          </div>

          <div className="rounded-2xl bg-[#1a1033] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-fuchsia-300">
              Officers
            </h3>
            <dl className="mt-2">
              {officers.map(([role, name]) => (
                <div key={`${role}-${name}`} className="border-b border-white/15 py-2">
                  <dt className="text-xs text-white/60">{role}</dt>
                  <dd className="font-semibold">{name}</dd>
                </div>
              ))}
            </dl>

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-fuchsia-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Gaming Club",
                `Hi,\n\nI'd like to learn more about Gaming Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-fuchsia-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#1a1033] transition-colors hover:bg-fuchsia-200"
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
