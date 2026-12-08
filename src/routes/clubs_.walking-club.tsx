import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Footprints, Mail, Sparkles, Sun } from "lucide-react";
import photoWalking1 from "@/assets/photo-walking-club-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/walking-club")({
  head: () => ({
    meta: [
      { title: `Walking Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Group walks during breaks to stay active and meet coworkers.",
      },
    ],
  }),
  component: WalkingClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Jane Ryan"],
  ["Vice President", "Amelia Thomas"],
  ["Treasurer", "Virginia Bixler"],
  ["Secretary", "Sandra Suzuki"],
];

const highlights = [
  {
    icon: Footprints,
    title: "Walk together",
    body: "Group walks during work hours, lunch breaks and after work — a low-impact way to stay active with coworkers.",
  },
  {
    icon: Sun,
    title: "Safe routes",
    body: "Members share and learn safe walking routes around campus, so newcomers always have somewhere to start.",
  },
  {
    icon: Sparkles,
    title: "Celebrate the miles",
    body: "Milestones get marked with a walk to a local juice bar — consistency is the whole point, not speed.",
  },
];

function WalkingClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0f3d2e] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-emerald-300">
            ATC · Wellness club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Walking Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Group walks during work hours, lunch breaks and after work so employees can stay active
            together — no pace requirement, just consistency.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div
              key={title}
              className="rounded-2xl border border-emerald-900/10 bg-emerald-50/60 p-7"
            >
              <Icon className="size-7 text-emerald-700" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <img src={photoWalking1} alt="" loading="lazy" className="h-full w-full object-cover" />
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Walks happen during work and lunch breaks or after hours, with no pressure to keep any
              particular pace — the goal is gradual, consistent exercise, not a race. The club has
              joined group events like the LA BIG 5K, and getting refreshed together is as much the
              point as the walking itself.
            </p>
            <div className="mt-8 rounded-2xl bg-emerald-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-emerald-700">
                Officers
              </h3>
              <dl className="mt-2">
                {officers.map(([role, name]) => (
                  <div key={`${role}-${name}`} className="border-b border-emerald-900/10 py-2">
                    <dt className="text-xs text-slate-500">{role}</dt>
                    <dd className="font-semibold text-ink">{name}</dd>
                  </div>
                ))}
              </dl>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in Walking Club",
                  `Hi,\n\nI'd like to learn more about Walking Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#0f3d2e] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#145a44]"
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
