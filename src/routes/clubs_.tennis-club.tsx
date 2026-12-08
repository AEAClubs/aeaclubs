import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, GraduationCap, Mail, MapPin } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/tennis-club")({
  head: () => ({
    meta: [
      { title: `Tennis Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Group workouts, individual lessons and court listings.",
      },
    ],
  }),
  component: TennisClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Michael Munn"],
  ["Treasurer", "Jason Cardema"],
];

const courts = [
  { name: "Del Aire Park", cost: "Free", detail: "4 courts, just east of Bldg. D8" },
  { name: "Hermosa Beach Courts", cost: "Free", detail: "6 courts, plus 2 more a block west" },
  { name: "El Segundo Recreation Park", cost: "Free", detail: "7 courts" },
  { name: "Mira Costa High School", cost: "$9/hr", detail: "8 courts" },
];

function TennisClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0d3b2e] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-lime-300">
            ATC · South Bay courts
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Tennis Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Group workouts, individual lessons and a running list of courts around the South Bay —
            for beginners through advanced players.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              The club runs weekend group workouts at courts around the South Bay and keeps a
              running list of where to play on your own, free or paid. Members have organized free
              lessons from certified instructors for anyone new to the club, win or lose. Dues are
              due each October, with a half-price rate starting in April for anyone joining partway
              through the year.
            </p>

            <h3 className="mt-8 flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-lime-800">
              <MapPin className="size-4" aria-hidden />
              Courts
            </h3>
            <ul className="mt-3 grid gap-3 sm:grid-cols-2">
              {courts.map((court) => (
                <li key={court.name} className="rounded-xl bg-lime-50/60 p-4">
                  <p className="font-semibold text-ink">{court.name}</p>
                  <p className="text-sm text-slate-600">
                    {court.cost} · {court.detail}
                  </p>
                </li>
              ))}
            </ul>

            <div className="mt-6 flex items-start gap-3 rounded-xl bg-lime-50/60 p-4">
              <GraduationCap className="mt-0.5 size-5 shrink-0 text-lime-800" aria-hidden />
              <p className="text-sm leading-relaxed text-slate-600">
                Certified instructors among the members have offered free promotional lessons to new
                club members — ask at a group workout if one's currently available.
              </p>
            </div>
          </div>

          <div className="rounded-2xl bg-[#0d3b2e] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-lime-300">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-lime-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Tennis Club",
                `Hi,\n\nI'd like to learn more about Tennis Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-lime-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#0d3b2e] transition-colors hover:bg-lime-200"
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
