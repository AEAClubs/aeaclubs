import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/aerovision-toastmasters")({
  head: () => ({
    meta: [
      { title: `Aerovision Toastmasters — Aerospace Employees Association` },
      {
        name: "description",
        content: "Public speaking practice, Wednesdays at noon.",
      },
    ],
  }),
  component: AerovisionToastmastersPage,
});

const officers: [role: string, name: string][] = [
  ["President", "Yoann Tagro"],
  ["Vice President", "Ed Fong"],
  ["Treasurer", "Kent Chiu"],
  ["VP Membership", "James Paget"],
  ["VP Public Relations", "Susan Ruth"],
  ["Secretary", "Raul Orozco"],
  ["Sergeant-at-Arms", "Ed Fong"],
];

function AerovisionToastmastersPage() {
  return (
    <main className="pb-28">
      <section className="bg-ink text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 text-xs font-medium uppercase tracking-[0.3em] text-brand-soft">
            ATC
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">
            Aerovision Toastmasters
          </h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Public speaking practice, Wednesdays at noon.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">About</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Practice formal presentations, impromptu speaking, critical listening and running
              meetings. Meets Wednesdays from noon to 1pm, in person and on Zoom.
            </p>
          </div>

          <div className="rounded-2xl bg-ink p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-brand-soft">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-brand-soft">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Aerovision Toastmasters",
                `Hi,\n\nI'd like to learn more about Aerovision Toastmasters.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-brand-soft px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-ink transition-colors hover:bg-white"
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
