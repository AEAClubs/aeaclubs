import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail, Fish, Camera, Waves } from "lucide-react";
import photoScuba from "@/assets/photo-scuba-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/scuba-club")({
  head: () => ({
    meta: [
      { title: `Scuba Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Scuba diving trips and related activities.",
      },
    ],
  }),
  component: ScubaClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Eric Frasco"],
  ["Vice President", "Bernard Jefferson"],
  ["Treasurer", "Joshua Stewart"],
  ["Secretary", "Andrew Feistel"],
];

const highlights = [
  {
    icon: Waves,
    title: "Club dives",
    body: "Boat trips to local dive spots like Catalina's Casino Point and Ship Rock, plus beach dives closer to home.",
  },
  {
    icon: Fish,
    title: "Gear for loan",
    body: "Tanks, regulator sets and other equipment available to certified members for a small per-trip fee.",
  },
  {
    icon: Camera,
    title: "All kinds of divers",
    body: "Some members hunt, some photograph, some just enjoy sightseeing — every interest is welcome.",
  },
];

function ScubaClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#042a3c] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-cyan-300">
            ATC · Certified divers welcome
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Scuba Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Scuba diving trips and related activities, with gear to borrow in between.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-cyan-900/10 bg-cyan-50/60 p-7">
              <Icon className="size-7 text-cyan-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Gives members access to the underwater world through club dives, educational videos,
              magazines and other media — some members hunt, some photograph, some just enjoy
              sightseeing. The Club subsidizes the first club-sponsored boat trip of each fiscal
              year and dives at charity events such as coastal clean-ups, with tanks and regulator
              sets available to certified members for a small fee.
            </p>
            <div className="mt-8 rounded-2xl bg-cyan-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-cyan-800">
                Officers
              </h3>
              <dl className="mt-2">
                {officers.map(([role, name]) => (
                  <div key={`${role}-${name}`} className="border-b border-cyan-900/10 py-2">
                    <dt className="text-xs text-slate-500">{role}</dt>
                    <dd className="font-semibold text-ink">{name}</dd>
                  </div>
                ))}
              </dl>
              <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-cyan-800">
                Contact
              </h3>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in Scuba Club",
                  `Hi,\n\nI'd like to learn more about Scuba Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#042a3c] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#0a3e56]"
              >
                <Mail className="size-4" aria-hidden />
                Connect
              </a>
            </div>
          </div>
          <img src={photoScuba} alt="" loading="lazy" className="h-full w-full object-cover" />
        </div>
      </section>
    </main>
  );
}
