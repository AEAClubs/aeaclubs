import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail, Radio, RadioTower, Satellite, Settings2 } from "lucide-react";
import photoAmateurRadio1 from "@/assets/photo-amateur-radio-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/amateur-radio-club")({
  head: () => ({
    meta: [
      { title: "Amateur Radio Club — Aerospace Employees Association" },
      {
        name: "description",
        content:
          "License study groups, repeater nets, and antenna builds. No license required to start.",
      },
    ],
  }),
  component: AmateurRadioClubPage,
});

const CONTACT = "Derek Alvarez";

const highlights = [
  {
    icon: Radio,
    title: "Weekly net",
    body: "Check in over the repeater every Monday night, license or not — listening counts.",
  },
  {
    icon: Settings2,
    title: "Study groups",
    body: "Free Technician and General exam prep, with club members as volunteer examiners.",
  },
  {
    icon: Satellite,
    title: "Antenna builds",
    body: "Hands-on builds — dipoles, J-poles, and the occasional satellite tracking rig.",
  },
];

function AmateurRadioClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0b2e23] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <div className="mt-10 flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
              <p className="font-mono text-xs uppercase tracking-[0.3em] text-emerald-300">
                CQ CQ CQ · Technical club
              </p>
              <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">
                Amateur Radio Club
              </h1>
              <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
                We build antennas, chase distant signals, and help each other earn a license. You
                don't need any gear or experience to show up — just curiosity about what's on the
                air.
              </p>
            </div>
            <RadioTower className="size-20 shrink-0 text-emerald-300/80 md:size-24" aria-hidden />
          </div>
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

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-[1fr_1fr]">
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Meetings start with a round of check-ins over the club repeater, then move into
              whatever's on the bench that week — a kit build, a propagation talk, or exam prep for
              anyone studying toward a license. Loaner handhelds are available for new members who
              want to try before they buy.
            </p>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Monthly presentations cover topics like Winlink, antenna projects and digital modes,
              and the club wraps up the year with a holiday party. A handful of us also volunteer
              for event communications on campus, so the skills you pick up here come in handy
              outside the clubhouse too.
            </p>
            <div className="mt-8 rounded-2xl bg-[#0b2e23] p-7 text-white">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-emerald-300">
                Meets
              </h3>
              <p className="mt-2 text-lg font-semibold">Mondays, 6:00 PM</p>
              <p className="text-white/70">Building 140 Workshop</p>
              <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-emerald-300">
                Contact
              </h3>
              <p className="mt-2 text-lg font-semibold">{CONTACT}</p>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in Amateur Radio Club",
                  `Hi ${CONTACT},\n\nI'd like to learn more about Amateur Radio Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-emerald-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#0b2e23] transition-colors hover:bg-emerald-200"
              >
                <Mail className="size-4" aria-hidden />
                Connect
              </a>
            </div>
          </div>
          <img
            src={photoAmateurRadio1}
            alt=""
            loading="lazy"
            className="h-full w-full object-cover"
          />
        </div>
      </section>
    </main>
  );
}
