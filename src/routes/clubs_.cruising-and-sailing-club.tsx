import { createFileRoute } from "@tanstack/react-router";
import { Anchor, ArrowLeft, Mail, Sailboat } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/cruising-and-sailing-club")({
  head: () => ({
    meta: [
      { title: `Cruising and Sailing Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Sailing trips and cruises along the Southern California coast.",
      },
    ],
  }),
  component: CruisingAndSailingClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: Sailboat,
    title: "Yearly calendar",
    body: "Land cruises, races and cruises to local yacht clubs and harbors, set out at the start of each year.",
  },
  {
    icon: Anchor,
    title: "Open to everyone",
    body: "Employees, retirees and others interested in boating are all welcome for the same small yearly due.",
  },
];

function CruisingAndSailingClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0a2a3a] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-cyan-300">
            ATC · Social club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">
            Cruising and Sailing Club
          </h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Sailing trips and cruises along the Southern California coast, for anyone who loves
            being on the water.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-2">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-cyan-900/10 bg-cyan-50/60 p-7">
              <Icon className="size-7 text-cyan-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Organizes a yearly calendar of sailing trips — land cruises, races, and cruises to
              local yacht clubs and harbors — for employees and retirees interested in boating,
              along with an annual holiday luncheon. Past trips have included cruises to Two Harbors
              and nearby yacht clubs for brunch or dinner.
            </p>
          </div>

          <div className="rounded-2xl bg-[#0a2a3a] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-cyan-300">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-cyan-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Cruising and Sailing Club",
                `Hi,\n\nI'd like to learn more about Cruising and Sailing Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-cyan-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#0a2a3a] transition-colors hover:bg-cyan-200"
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
