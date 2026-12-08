import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail, Swords, UserCheck, Wind } from "lucide-react";
import photoTaiChi from "@/assets/photo-tai-chi-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/tai-chi-club")({
  head: () => ({
    meta: [
      { title: `Tai Chi Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Yang, Wu and Chen style Tai Chi Chuan, plus Qigong.",
      },
    ],
  }),
  component: TaiChiClubPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: Wind,
    title: "Yang style focus",
    body: "Our core practice, with members and friends also studying Wu style, Chen style, Ba Gua Zhang, Xing Yi Quan and Yi Quan.",
  },
  {
    icon: Swords,
    title: "Multi-week sessions",
    body: "Classes run in structured sessions — forms, two-person work, sword applications and animal-form sets, often 16 sessions long.",
  },
  {
    icon: UserCheck,
    title: "Outside instructors",
    body: "Sessions are led by dedicated martial arts instructors, with some classes open to students who already have prior experience.",
  },
];

function TaiChiClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#1a2e22] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-emerald-300">
            ATC · Internal martial arts
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Tai Chi Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Yang style T'ai Chi Ch'uan and related Qigong forms, with members and friends also
            practicing Wu style, Chen style and other internal martial arts.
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
          <img src={photoTaiChi} alt="" loading="lazy" className="h-full w-full object-cover" />
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Practices Yang style T'ai Chi Ch'uan and related Qigong forms, with members and
              friends also studying Wu style, Chen style, Ba Gua Zhang, Xing Yi Quan and Yi Quan.
              Classes have run in multi-week sessions with outside instructors, covering five
              element forms, two-person forms, long staff exercises and animal-form sets.
            </p>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Sessions have also covered sword applications of the 32 forms, for students looking to
              take their practice further. Email below to ask what's currently running.
            </p>
          </div>
        </div>

        <div className="mt-14 rounded-3xl bg-white p-9">
          <div className="rounded-2xl bg-emerald-50 p-6 md:max-w-sm">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-emerald-700">
              Officers
            </h3>
            {officers.length > 0 ? (
              <dl className="mt-2">
                {officers.map(([role, name]) => (
                  <div key={`${role}-${name}`} className="border-b border-emerald-900/10 py-2">
                    <dt className="text-xs text-slate-600">{role}</dt>
                    <dd className="font-semibold text-ink">{name}</dd>
                  </div>
                ))}
              </dl>
            ) : (
              <p className="mt-2 text-slate-600">No officers listed yet.</p>
            )}
            <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-emerald-700">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Tai Chi Club",
                `Hi,\n\nI'd like to learn more about Tai Chi Club.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-[#1a2e22] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#24402f]"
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
