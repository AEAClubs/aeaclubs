import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, CircleDot, Mail, Target } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/disc-golf-club")({
  head: () => ({
    meta: [
      { title: `Disc Golf Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Lends disc golf gear to members for a small annual fee.",
      },
    ],
  }),
  component: DiscGolfClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: CircleDot,
    title: "Gear to borrow",
    body: "Discs and accessories checked out to paid members, typically for about a week at a time.",
  },
  {
    icon: Target,
    title: "Low-cost membership",
    body: "A small yearly fee covers employees and non-employees alike, including family members.",
  },
];

function DiscGolfClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#14321f] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-lime-300">
            ATC · Athletic club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Disc Golf Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            A members-only gear library for disc golf, with discs and accessories members can check
            out before hitting the course.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-2">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-lime-900/10 bg-lime-50/60 p-7">
              <Icon className="size-7 text-lime-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Lends out disc golf discs and accessories to paid members, typically for about a week
              at a time, with a quicker turnaround on new or popular items. Members get access to an
              online inventory list showing what's available before they reach out to an officer to
              check something out.
            </p>
          </div>

          <div className="rounded-2xl bg-[#14321f] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-lime-300">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-lime-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Disc Golf Club",
                `Hi,\n\nI'd like to learn more about Disc Golf Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-lime-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#14321f] transition-colors hover:bg-lime-200"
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
