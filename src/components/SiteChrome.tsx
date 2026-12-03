import { Link } from "@tanstack/react-router";
import { useState, type ReactNode } from "react";
import logo from "@/assets/aea-logo.png";
import { CONTACT_EMAIL, mailto } from "@/data/aea";
import { cn } from "@/lib/utils";

/** Page-width wrapper shared by the header, footer and every section. */
export const container = "mx-auto w-full max-w-[1280px] px-4 md:px-16";

const navItems = [
  { to: "/", label: "Home" },
  { to: "/clubs", label: "Clubs" },
  { to: "/documents", label: "Documents" },
  { to: "/photos", label: "Photos" },
] as const;

export function SiteHeader() {
  const [open, setOpen] = useState(false);
  const close = () => setOpen(false);
  const focusRing =
    "focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-white";

  return (
    <header className="sticky top-0 z-50 bg-brand text-white">
      <div
        className={cn(
          container,
          "flex min-h-16 flex-wrap items-center justify-between gap-x-6 md:min-h-18",
        )}
      >
        <Link to="/" onClick={close} className={cn("shrink-0", focusRing)}>
          <img
            src={logo}
            alt="Aerospace Employees Association"
            width={259}
            height={83}
            className="h-10 w-auto"
          />
        </Link>

        <button
          type="button"
          onClick={() => setOpen((value) => !value)}
          aria-expanded={open}
          aria-controls="main-nav"
          className={cn(
            "cursor-pointer rounded-[4px] border border-white/50 px-3.5 py-1.5 md:hidden",
            focusRing,
          )}
        >
          Menu
        </button>

        <nav
          id="main-nav"
          aria-label="Main"
          className={cn("w-full md:block md:w-auto", open ? "block" : "hidden")}
        >
          <ul className="flex flex-col gap-2 pb-4 pt-2 md:flex-row md:gap-8 md:p-0">
            {navItems.map((item) => (
              <li key={item.to}>
                <Link
                  to={item.to}
                  onClick={close}
                  activeOptions={{ exact: item.to === "/" }}
                  activeProps={{ className: "font-bold" }}
                  className={cn("hover:underline", focusRing)}
                >
                  {item.label}
                </Link>
              </li>
            ))}
            <li>
              <a href={mailto(CONTACT_EMAIL)} className={cn("hover:underline", focusRing)}>
                Contact us
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </header>
  );
}

export function SiteFooter() {
  return (
    <footer className="bg-brand text-sm text-white">
      <div
        className={cn(
          container,
          "flex min-h-14 flex-wrap items-center justify-between gap-x-6 gap-y-1 py-3",
        )}
      >
        <p>© {new Date().getFullYear()} Aerospace Employees Association</p>
        <a
          href={mailto(CONTACT_EMAIL)}
          className="underline underline-offset-3 focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-white"
        >
          {CONTACT_EMAIL}
        </a>
      </div>
    </footer>
  );
}

export function Eyebrow({ children, className }: { children: ReactNode; className?: string }) {
  return (
    <p className={cn("text-xs font-medium uppercase tracking-[0.2em] text-brand", className)}>
      {children}
    </p>
  );
}

/** Eyebrow, large title and intro paragraph at the top of the Documents and Photos pages. */
export function PageIntro({
  eyebrow,
  title,
  children,
}: {
  eyebrow: string;
  title: string;
  children: ReactNode;
}) {
  return (
    <header>
      <Eyebrow>{eyebrow}</Eyebrow>
      <h1 className="mt-5.5 text-5xl font-bold tracking-tight text-ink md:text-6xl">{title}</h1>
      <p className="mt-7 max-w-2xl text-lg leading-relaxed text-slate-600">{children}</p>
    </header>
  );
}
