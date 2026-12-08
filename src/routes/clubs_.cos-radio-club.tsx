import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Antenna, GraduationCap, Mail, Radio } from "lucide-react";
import photoCosRadio1 from "@/assets/photo-cos-radio-club-1.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/cos-radio-club")({
  head: () => ({
    meta: [
      { title: `COS Radio Club — Aerospace Employees Association` },
      {
        name: "description",
        content: "Amateur radio and STEM activities with students.",
      },
    ],
  }),
  component: CosRadioClubPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Sarah Ostapchuk"],
  ["Vice President", "Julie Damme"],
  ["Treasurer", "Chris Riley"],
  ["Secretary", "Ron Jackson"],
];

const highlights = [
  {
    icon: Radio,
    title: "Amateur radio",
    body: "Hobby and social ham radio use among members, for anyone from brand new to licensed.",
  },
  {
    icon: GraduationCap,
    title: "STEM with students",
    body: "Science and engineering activities with local Colorado Springs students throughout the year.",
  },
  {
    icon: Antenna,
    title: "Special event stations",
    body: "Runs special event stations at community science festivals, getting kids on the air and handing out QSL cards.",
  },
];

function CosRadioClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#102a43] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-sky-300">
            Colorado Springs · Technical club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">COS Radio Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Amateur radio for hobby and social use, along with science and engineering activities
            with local students.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-sky-900/10 bg-sky-50/60 p-7">
              <Icon className="size-7 text-sky-800" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <img src={photoCosRadio1} alt="" loading="lazy" className="h-full w-full object-cover" />
          <div className="flex flex-col justify-center p-9">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Members run the club's amateur radio stations for hobby and social use, and have
              organized special event stations at community events like Colorado College's Cool
              Science Festival — getting children on the air for the first time and handing out QSL
              cards to every station that makes contact.
            </p>
            <div className="mt-8 rounded-2xl bg-sky-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-sky-800">
                Officers
              </h3>
              <dl className="mt-2">
                {officers.map(([role, name]) => (
                  <div key={`${role}-${name}`} className="border-b border-sky-900/10 py-2">
                    <dt className="text-xs text-slate-500">{role}</dt>
                    <dd className="font-semibold text-ink">{name}</dd>
                  </div>
                ))}
              </dl>
              <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-sky-800">
                Contact
              </h3>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in COS Radio Club",
                  `Hi,\n\nI'd like to learn more about COS Radio Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#102a43] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#1a3a5c]"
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
