import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, BookOpen, Mail, Users } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/human-development-club")({
  head: () => ({
    meta: [
      { title: `Human Development Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "A lending library and discussions on personal growth.",
      },
    ],
  }),
  component: HumanDevelopmentClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: BookOpen,
    title: "Lending library",
    body: "An assortment of lecture tapes and discs that members can check out for up to a month.",
  },
  {
    icon: Users,
    title: "Lunchtime discussions",
    body: "A monthly topic discussion led by a club member on a subject related to human development.",
  },
];

function HumanDevelopmentClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#2e1a3d] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-violet-300">
            ATC
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">
            Human Development Club
          </h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            A lending library, lectures and discussions on personal growth.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-2">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div
              key={title}
              className="rounded-2xl border border-violet-900/10 bg-violet-50/60 p-7"
            >
              <Icon className="size-7 text-violet-700" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Gives members a chance to develop their highest potentials through a lending library,
              lectures, workshops and discussions on a wide variety of subjects, including
              philosophy, psychology, relationships, mental and physical health, the arts, science
              and spirituality.
            </p>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Lectures are given by speakers who have distinguished themselves in one of these
              fields, and the club also holds periodic smaller-group meetings for members who want
              to dig into a specific aspect of the human condition in more depth.
            </p>
          </div>

          <div className="rounded-2xl bg-[#2e1a3d] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-violet-300">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-violet-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Human Development Club",
                `Hi,\n\nI'd like to learn more about Human Development Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-violet-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#2e1a3d] transition-colors hover:bg-violet-200"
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
