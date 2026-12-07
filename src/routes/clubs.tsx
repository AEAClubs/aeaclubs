import { createFileRoute, useLocation } from "@tanstack/react-router";
import { useEffect, useRef, useState } from "react";
import { ClubDialog } from "@/components/ClubDialog";
import { LocationFilter } from "@/components/LocationFilter";
import { container } from "@/components/SiteChrome";
import { clubSlug, clubs, type Club } from "@/data/aea";
import { cn } from "@/lib/utils";

export const Route = createFileRoute("/clubs")({
  head: () => ({
    meta: [
      { title: "Clubs — Aerospace Employees Association" },
      {
        name: "description",
        content: "Browse AEA clubs by location, see who runs each one and email about joining.",
      },
      { property: "og:title", content: "Clubs — Aerospace Employees Association" },
      { property: "og:description", content: "Find an AEA club and email about joining." },
    ],
  }),
  component: ClubsPage,
});

const sortedClubs = [...clubs].sort((a, b) => a.name.localeCompare(b.name, "en"));

// Named places come first in alphabetical order; the catch-all answers go last.
const catchAll = ["Multiple sites", "Other location"];
const locationOptions = [...new Set(clubs.map((club) => club.site))]
  .sort((a, b) => catchAll.indexOf(a) - catchAll.indexOf(b) || a.localeCompare(b, "en"))
  .map((name) => ({ name, count: clubs.filter((club) => club.site === name).length }));

const columns = "md:grid-cols-[minmax(0,1fr)_170px_190px_24px]";
const focusRing =
  "focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-brand";
const rowId = (slug: string) => `club-${slug}`;

function matchesSearch(club: Club, query: string) {
  const officerNames = club.officers.map(([, name]) => name);
  return [club.name, club.summary, club.about, ...officerNames]
    .join(" ")
    .toLowerCase()
    .includes(query.trim().toLowerCase());
}

function ClubsPage() {
  const [query, setQuery] = useState("");
  const [locations, setLocations] = useState<string[]>([]);
  const searchRef = useRef<HTMLInputElement>(null);
  // With no location ticked, every club shows.
  const shown = sortedClubs.filter(
    (club) =>
      (locations.length === 0 || locations.includes(club.site)) && matchesSearch(club, query),
  );

  // The open club lives in the address bar, so each club has a link of its own.
  const navigate = Route.useNavigate();
  const hash = useLocation({ select: (location) => location.hash });
  const selected = sortedClubs.find((club) => clubSlug(club) === hash);
  const lastSlug = useRef("");
  useEffect(() => {
    if (hash) lastSlug.current = hash;
  }, [hash]);

  const setHash = (slug: string) =>
    void navigate({
      to: ".",
      hash: slug,
      replace: true,
      resetScroll: false,
      hashScrollIntoView: false,
    });

  const clearFilters = () => {
    setQuery("");
    setLocations([]);
    searchRef.current?.focus();
  };

  return (
    <main className="flex-1 bg-white">
      <div className={cn(container, "pb-10 pt-7 md:pt-12")}>
        <h1 className="text-4xl font-semibold leading-tight text-ink">Clubs</h1>
        <p className="mb-6 mt-2 text-[17px] text-slate-600">
          {clubs.length} clubs run by employees and retirees. Select a club to see who runs it and
          how to join.
        </p>

        <div className="mb-5 flex flex-wrap items-center gap-2">
          <input
            ref={searchRef}
            type="search"
            value={query}
            onChange={(event) => setQuery(event.target.value)}
            aria-label="Search clubs"
            placeholder="Search clubs, activities or officers"
            className={cn(
              "h-[42px] min-w-0 flex-1 rounded-[4px] border border-slate-400 bg-white px-3 md:w-80 md:flex-none",
              focusRing,
            )}
          />
          <LocationFilter options={locationOptions} selected={locations} onChange={setLocations} />
        </div>

        <div
          aria-hidden
          className={cn(
            "hidden gap-x-4 border-b-2 border-ink px-2 py-2.5 text-[15px] font-semibold md:grid",
            columns,
          )}
        >
          <span>Club</span>
          <span>Location</span>
          <span>President</span>
          <span />
        </div>
        <ul className="border-t-2 border-ink md:border-t-0">
          {shown.map((club) => {
            const slug = clubSlug(club);
            const president = club.officers.find(([role]) => role === "President")?.[1];
            return (
              <li key={slug}>
                <button
                  type="button"
                  id={rowId(slug)}
                  aria-haspopup="dialog"
                  onClick={() => setHash(slug)}
                  className={cn(
                    "group grid w-full cursor-pointer grid-cols-[minmax(0,1fr)_20px] items-center gap-x-4 gap-y-1 border-b border-slate-300 px-2 py-3 text-left hover:bg-slate-100",
                    columns,
                    focusRing,
                  )}
                >
                  <span className="col-start-1 md:col-start-auto">
                    <span className="block text-lg font-semibold leading-snug text-brand-dark group-hover:underline">
                      {club.name}
                    </span>
                    <span className="block text-[15px] text-slate-600">{club.summary}</span>
                  </span>
                  <span className="col-start-1 text-sm md:col-start-auto md:text-base">
                    {club.site}
                  </span>
                  <span className={cn("hidden md:block", !president && "text-slate-600")}>
                    <span className="sr-only">President: </span>
                    {president ?? "Not listed"}
                  </span>
                  <span
                    aria-hidden
                    className="col-start-2 row-span-2 row-start-1 text-right text-[22px] leading-none text-slate-600 md:col-start-auto md:row-auto"
                  >
                    ›
                  </span>
                </button>
              </li>
            );
          })}
          {shown.length === 0 && (
            <li className="border-b border-slate-300 px-2 py-10">
              <p>No clubs match.</p>
              <button
                type="button"
                onClick={clearFilters}
                className={cn("cursor-pointer text-brand-dark underline", focusRing)}
              >
                Clear search and filters
              </button>
            </li>
          )}
        </ul>
        <p role="status" className="mx-2 mt-3.5 text-sm text-slate-600">
          {`Showing ${shown.length} of ${clubs.length} clubs`}
        </p>
      </div>

      <ClubDialog
        club={selected}
        onClose={() => setHash("")}
        onReturnFocus={() => document.getElementById(rowId(lastSlug.current))?.focus()}
      />
    </main>
  );
}
