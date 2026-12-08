import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail, Mountain, Bus, PartyPopper } from "lucide-react";
import photoSkiClub from "@/assets/photo-ski-club-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/ski-and-board-club")({
  head: () => ({
    meta: [
      { title: `Ski and Board Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Mammoth trips, a big annual trip and social events.",
      },
    ],
  }),
  component: SkiAndBoardClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Susan Hastings"],
  ["Ski Vice President", "Keith Leavitt"],
  ["Social Vice President", "Brenda-Jean Shephard"],
  ["Treasurer", "Andy Dawdy"],
  ["Secretary", "Adina Matache"],
  ["Super Trip Leader", "Rose Leavitt"],
  ["Webmaster", "Brian Koester"],
];

const highlights = [
  {
    icon: Bus,
    title: "Mammoth trips",
    body: "Several trips a year, usually with a bus from the South Bay so nobody has to drive.",
  },
  {
    icon: Mountain,
    title: "The big trip",
    body: "A week-long or longer trip somewhere new in the world, planned well ahead for anyone who wants to join.",
  },
  {
    icon: PartyPopper,
    title: "Social calendar",
    body: "Happy hours through the season, an annual banquet and a summer picnic.",
  },
];

function SkiAndBoardClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0f1b2d] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-sky-300">
            ATC · Winter trips and year-round socials
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Ski and Board Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Mammoth trips, a big annual trip and social events for skiers and riders of every level.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-sky-900/10 bg-sky-50/60 p-7">
              <Icon className="size-7 text-sky-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <img src={photoSkiClub} alt="" loading="lazy" className="h-full w-full object-cover" />
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Skiing, snowboarding and socializing. Several Mammoth trips each year, usually with a
              bus from the South Bay, plus a week-long or longer trip somewhere new in the world,
              happy hours, an annual banquet and a picnic.
            </p>
            <div className="mt-8 rounded-2xl bg-sky-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-sky-800">
                Officers
              </h3>
              <dl className="mt-2">
                {officers.map(([role, name]) => (
                  <div key={`${role}-${name}`} className="border-b border-sky-900/10 py-2">
                    <dt className="text-xs text-slate-500">{role}</dt>
                    <dd className="font-semibold text-ink">{name}</dd>
                  </div>
                ))}
              </dl>
              <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-sky-800">
                Contact
              </h3>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in Ski and Board Club",
                  `Hi,\n\nI'd like to learn more about Ski and Board Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#0f1b2d] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#162640]"
              >
                <Mail className="size-4" aria-hidden />
                Connect
              </a>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
