import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail, Moon, Sparkles, Telescope } from "lucide-react";
import photoStargaze from "@/assets/photo-stargaze.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/astronomy-club")({
  head: () => ({
    meta: [
      { title: "Astronomy Club — Aerospace Employees Association" },
      {
        name: "description",
        content:
          "A lending library of telescopes and binoculars, astrophotography workshops, and dark-sky trips.",
      },
    ],
  }),
  component: AstronomyClubPage,
});

const CONTACT = "Owen Castillo";

const highlights = [
  {
    icon: Telescope,
    title: "Gear library",
    body: "Check out a telescope or binoculars for the weekend — no equipment of your own required.",
  },
  {
    icon: Sparkles,
    title: "Astrophotography",
    body: "Workshops on stacking, tracking mounts, and editing — bring any camera, even a phone.",
  },
  {
    icon: Moon,
    title: "Dark-sky trips",
    body: "A couple of trips a year out past the light pollution, carpools arranged in advance.",
  },
];

function AstronomyClubPage() {
  return (
    <main className="pb-28">
      <section className="relative overflow-hidden bg-[#070a1f] text-white">
        <div
          className="pointer-events-none absolute inset-0 opacity-50"
          style={{
            backgroundImage:
              "radial-gradient(1px 1px at 20% 30%, white, transparent), radial-gradient(1px 1px at 60% 15%, white, transparent), radial-gradient(1.5px 1.5px at 80% 60%, white, transparent), radial-gradient(1px 1px at 35% 75%, white, transparent), radial-gradient(1px 1px at 90% 85%, white, transparent), radial-gradient(1.5px 1.5px at 10% 90%, white, transparent), radial-gradient(1px 1px at 50% 50%, white, transparent)",
            backgroundSize: "600px 600px",
          }}
          aria-hidden
        />
        <div className={cn(container, "relative pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-indigo-300">
            New moon weekends · Technical club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Astronomy Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Telescopes, binoculars, and a shared love of looking up. We meet when the sky is
            darkest and lend out the gear in between.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-indigo-900/10 bg-indigo-50/60 p-7">
              <Icon className="size-7 text-indigo-700" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <img
            src={photoStargaze}
            alt=""
            loading="lazy"
            className="h-full w-full object-cover"
          />
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              First Friday of the month, weather permitting, we set up on the Observation Deck
              with whatever's in the gear closet. Beginners are paired with someone who can show
              you how to find your first target, and the group chat stays busy between meetings
              with "look up tonight" tips.
            </p>
            <div className="mt-8 rounded-2xl bg-indigo-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-indigo-700">
                Meets
              </h3>
              <p className="mt-2 text-lg font-semibold text-ink">First Friday, 8:00 PM</p>
              <p className="text-slate-600">Observation Deck</p>
              <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-indigo-700">
                Contact
              </h3>
              <p className="mt-2 text-lg font-semibold text-ink">{CONTACT}</p>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in Astronomy Club",
                  `Hi ${CONTACT},\n\nI'd like to learn more about Astronomy Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#070a1f] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#101538]"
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
