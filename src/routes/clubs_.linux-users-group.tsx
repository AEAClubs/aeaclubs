import { createFileRoute } from "@tanstack/react-router";
import { ArrowLeft, Disc3, Mail, MessageSquare, Terminal } from "lucide-react";
import { container } from "@/components/SiteChrome";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs_/linux-users-group")({
  head: () => ({
    meta: [
      { title: `Linux Users Group — Aerospace Employees Association` },
      {
        name: "description",
        content: "Linux support, installation help and monthly talks.",
      },
    ],
  }),
  component: LinuxUsersGroupPage,
});

const officers: [role: string, name: string][] = [];

const highlights = [
  {
    icon: Terminal,
    title: "Installation help",
    body: "Free installation discs and hands-on help with any issues members run into getting Linux running.",
  },
  {
    icon: MessageSquare,
    title: "Monthly talks",
    body: "Meets about once a month, aiming for the first week, with guest speakers on topics like remote access tools and new distributions.",
  },
  {
    icon: Disc3,
    title: "Open to anyone",
    body: "Anyone who wants to be a member can be one — dues go toward installation discs, pizza and club resources.",
  },
];

function LinuxUsersGroupPage() {
  return (
    <main className="pb-28">
      <section className="bg-[#101418] text-white">
        <div className={cn(container, "pb-16 pt-12")}>
          <a
            href="/clubs"
            className="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-white/70 transition-colors hover:text-white"
          >
            <ArrowLeft className="size-3.5" aria-hidden />
            All clubs
          </a>

          <p className="mt-10 font-mono text-xs uppercase tracking-[0.3em] text-amber-300">
            ATC · AeroLUG
          </p>
          <h1 className="mt-4 text-5xl font-bold tracking-tight md:text-6xl">Linux Users Group</h1>
          <p className="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
            A forum for the learning, support and use of the Linux operating system.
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

        <div className="mt-14 grid gap-10 rounded-3xl bg-white p-9 md:grid-cols-[1.3fr_1fr]">
          <div>
            <h2 className="text-2xl font-bold tracking-tight text-ink">What to expect</h2>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              A forum for learning, support and use of the Linux operating system, offering
              installation discs and help with Linux issues. Meets about once a month with guest
              speakers on topics of interest, from the latest distributions to using Linux for
              remote access.
            </p>
            <p className="mt-4 text-base leading-relaxed text-slate-600">
              Club activities have included discussing the latest Linux news, providing members with
              installation discs, and inviting guest speakers to present on topics of interest.
            </p>
          </div>

          <div className="rounded-2xl bg-[#101418] p-7 text-white">
            <h3 className="text-xs font-medium uppercase tracking-[0.2em] text-amber-300">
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

            <h3 className="mt-6 text-xs font-medium uppercase tracking-[0.2em] text-amber-300">
              Contact
            </h3>
            <a
              href={mailto(
                CONTACT_EMAIL,
                "Interested in Linux Users Group",
                `Hi,\n\nI'd like to learn more about Linux Users Group.\n`,
              )}
              className="mt-4 inline-flex items-center gap-2.5 rounded-full bg-amber-300 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#101418] transition-colors hover:bg-amber-200"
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
