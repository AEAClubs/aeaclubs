import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Mail } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/aerospace-holiday-gift-drive")({
  head: () => ({
    meta: [
      { title: `Aerospace Holiday Gift Drive — Aerospace Employees Association` },
      {
        name: "description",
        content: "Support the local community through the annual gift drive.",
      },
    ],
  }),
  component: AerospaceHolidayGiftDrivePage,
});

const officers: [role: string, name: string][] = [
  ["President", "Laura Miramontes"],
  ["Vice President", "Kasi Veliz"],
  ["Treasurer", "Angela Farmer"],
  ["Secretary", "Mattie Germann"],
];

function AerospaceHolidayGiftDrivePage() {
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
            Multiple sites
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">
            Aerospace Holiday Gift Drive
          </h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            Support the local community through the annual gift drive.
          </p>
        </div>
      </section>

      <section className={cn(container, "pt-14")}>
        <div className="grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">About</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Gives employees a way to support their local community by contributing to the annual
              holiday gift drive.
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
                "Interested in Aerospace Holiday Gift Drive",
                `Hi,\n\nI'd like to learn more about Aerospace Holiday Gift Drive.\n`,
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
