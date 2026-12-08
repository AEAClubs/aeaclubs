import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, BookOpen, Mail, Tag, Trophy } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/table-tennis-club")({
  head: () => ({
    meta: [
      { title: `Table Tennis Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Singles, doubles and a company-wide tournament.",
      },
    ],
  }),
  component: TableTennisClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Christopher Sagrillo"],
  ["Treasurer", "Filip Rysanek"],
];

const highlights = [
  {
    icon: Trophy,
    title: "Company-wide tournament",
    body: "An annual tournament open to the whole company, plus regular practice and games on quality equipment.",
  },
  {
    icon: Tag,
    title: "Equipment discounts",
    body: "Members get a discount on personal paddles and gear bought through the club.",
  },
  {
    icon: BookOpen,
    title: "Lending library",
    body: "A collection of instructional videos and books members can check out to improve their game.",
  },
];

function TableTennisClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#7a0e18] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-red-200">
            ATC · Athletic club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Table Tennis Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Practice, games and tournaments with quality equipment and quality players, whatever
            your level.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-red-900/10 bg-red-50/60 p-7">
              <Icon className="size-7 text-red-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Singles and doubles on campus, an annual company-wide tournament, training and club
              equipment, plus a lending library of instructional videos and books. The club has
              historically offered discounted rates on personal paddles and gear, and occasional
              coaching sessions for members looking to improve.
            </p>
          </div>

          <div className="rounded-2xl bg-[#7a0e18] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-red-200">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-red-200">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Table Tennis Club",
                `Hi,\n\nI'd like to learn more about Table Tennis Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-red-200 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#7a0e18] transition-colors hover:bg-red-100"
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
