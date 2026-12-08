import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Drill, Hammer, Mail, Wrench } from "lucide-react";
import photoProject from "@/assets/photo-project.jpg";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/diy-club")({
  head: () => ({
    meta: [
      { title: "DIY Club — Aerospace Employees Association" },
      {
        name: "description",
        content:
          "Woodworking, electronics, and 3D printing. Bring a project or borrow the tool wall.",
      },
    ],
  }),
  component: DiyClubPage,
});

const CONTACT = "Renee Cho";

const highlights = [
  {
    icon: Hammer,
    title: "Tool wall",
    body: "Hand tools, power tools, and a 3D printer queue — sign up for a slot or walk in.",
  },
  {
    icon: Wrench,
    title: "Bring your own",
    body: "Half the room is working on their own project; the other half is helping out.",
  },
  {
    icon: Drill,
    title: "Skill swaps",
    body: "Short demos between builds — soldering, basic woodworking joints, printer tuning.",
  },
];

function DiyClubPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#2b1a0e] text-white">
        <div
          className="pointer-events-none absolute inset-0"
          style={{
            backgroundImage:
              "repeating-linear-gradient(45deg, rgba(255,196,0,0.06) 0, rgba(255,196,0,0.06) 2px, transparent 2px, transparent 14px)",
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

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-amber-400">
            Wednesday workshop · Technical club
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">DIY Club</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Woodworking, electronics, 3D printing — the workshop is open and the tool wall is
            yours to borrow. Bring a half-finished project or start one from scratch.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-6 md:grid-cols-3">
          {highlights.map(({ icon: Icon, title, body }) => (
            <div key={title} className="rounded-2xl border border-amber-900/10 bg-amber-50/60 p-7">
              <Icon className="size-7 text-amber-700" aria-hidden />
              <h2 className="mt-4 text-lg font-semibold tracking-tight text-ink">{title}</h2>
              <p className="mt-2 text-sm leading-relaxed text-slate-600">{body}</p>
            </div>
          ))}
        </div>

        <div className="mt-14 grid gap-10 overflow-hidden rounded-3xl bg-white md:grid-cols-2">
          <div className="order-2 flex flex-col justify-center p-9 md:order-1">
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Doors open at 5:30 and the workshop stays loud until the last project's cleaned
              up. New members get a quick safety walkthrough on the tools they want to use, then
              they're set loose. No project is too small — we've helped fix a wobbly chair and
              build a trivia buzzer system in the same week.
            </p>
            <div className="mt-8 rounded-2xl bg-amber-50 p-6">
              <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-amber-700">
                Meets
              </h3>
              <p className="mt-2 text-lg font-semibold text-ink">Wednesdays, 5:30 PM</p>
              <p className="text-slate-600">Building 140 Workshop</p>
              <h3 className="mt-5 text-xs font-medium uppercase tracking-[0.2em] text-amber-700">
                Contact
              </h3>
              <p className="mt-2 text-lg font-semibold text-ink">{CONTACT}</p>
              <a
                href={mailto(
                  CONTACT_EMAIL,
                  "Interested in DIY Club",
                  `Hi ${CONTACT},\n\nI'd like to learn more about DIY Club.\n`,
                )}
                className="mt-6 inline-flex items-center gap-2.5 rounded-full bg-[#2b1a0e] px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-white transition-colors hover:bg-[#3d2513]"
              >
                <Mail className="size-4" aria-hidden />
                Connect
              </a>
            </div>
          </div>
          <img
            src={photoProject}
            alt=""
            loading="lazy"
            className="order-1 h-full w-full object-cover md:order-2"
          />
        </div>
      </section>
    </main>
  );
}
