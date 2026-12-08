import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail, Trophy, Flag, Users } from "lucide-react";
import photoGolfClub from "@/assets/photo-golf-club-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/golf-club")({
  head: () => ({
    meta: [
      { title: `Golf Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Monthly tournaments and a summer twilight league.",
      },
    ],
  }),
  component: GolfClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: Flag,
    title: "Monthly tournaments",
    body: "Roughly monthly rounds at courses around Southern California, scored under USGA rules.",
  },
  {
    icon: Trophy,
    title: "Club championships",
    body: "The Club Championship, Best Ball Championship and President's Cup, the last played over a weekend in Palm Springs.",
  },
  {
    icon: Users,
    title: "Twilight league",
    body: "A summer twilight league alongside the regular tournament schedule, open to all skill levels.",
  },
];

function GolfClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0b3d0b] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-lime-300">
            ATC · Tee times year-round
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Golf Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Monthly tournaments and a summer twilight league, for members of every handicap.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-lime-900/10 bg-lime-50/60 p-7">
              <Icon className="size-7 text-lime-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <img src={photoGolfClub} alt="" loading="lazy" className="h-full w-full object-cover" />
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Runs roughly monthly tournaments at courses around Southern California, including
              weekend trips, plus a summer twilight league and an annual President's Cup. Flight
              winners with enough rounds in the preceding year qualify for the Club Championship and
              Best Ball Championship, both decided at the same fall event. Tournament fees cover
              green fees and a prize fund, and the Club covers extra costs at pricier courses where
              it can.
            </p>
            <div className="mt-8 rounded-2xl bg-lime-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-lime-800">
                Officers
              </h3>
              {officers.length > 0 ? (
                <dl className="mt-2">
                  {officers.map(([role, name]) => (
                    <div key={`${role}-${name}`} className="border-b border-lime-900/10 py-2">
                      <dt className="text-xs text-slate-500">{role}</dt>
                      <dd className="font-semibold text-ink">{name}</dd>
                    </div>
                  ))}
                </dl>
              ) : (
                <p className="mt-2 text-slate-600">No officers listed yet.</p>
              )}
              <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-lime-800">
                Contact
              </h3>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in Golf Club",
                  `Hi,\n\nI'd like to learn more about Golf Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#0b3d0b] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#124f12]"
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
