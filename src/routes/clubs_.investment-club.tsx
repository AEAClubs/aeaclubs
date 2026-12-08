import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, BookOpen, CalendarClock, Mail, TrendingUp } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/investment-club")({
  head: () => ({
    meta: [
      { title: `Investment Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Educational meetings and a library on investing and taxes.",
      },
    ],
  }),
  component: InvestmentClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: TrendingUp,
    title: "Investing topics",
    body: "Covers stocks, bonds, mutual funds, real estate, financial planning and taxes — all forms of personal investing.",
  },
  {
    icon: CalendarClock,
    title: "Monthly meetings",
    body: "Meets nominally on the third Wednesday of the month, open to all employees at no charge.",
  },
  {
    icon: BookOpen,
    title: "Club library",
    body: "Dues fund a library of investment periodicals, books and software that members can borrow.",
  },
];

function InvestmentClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#0f2a1f] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-lime-300">ATC</p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Investment Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Educational meetings and a library to help members plan their investments and financial
            affairs.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-lime-900/10 bg-lime-50/60 p-7">
              <Icon className="size-7 text-lime-700" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Provides educational information to help members plan their investments and financial
              affairs, covering stocks, bonds, mutual funds, real estate, financial planning and
              taxes. Past sessions have included speakers on basic investing, investing for the
              future, and balancing risk and return.
            </p>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Dues fund an investment library of periodicals, books and software that members can
              borrow, along with access to recordings of recent club presentations.
            </p>
          </div>

          <div className="rounded-2xl bg-[#0f2a1f] p-7 text-white">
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
                "Interested in Investment Club",
                `Hi,\n\nI'd like to learn more about Investment Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-lime-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#0f2a1f] transition-colors hover:bg-lime-200"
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
