import { Settings2 } from "lucide-react";
import { useRef } from "react";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { cn } from "@/lib/utils";

const focusRing =
  "focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-brand";

/**
 * A filter button that opens a list of location checkboxes. The choices are hidden once the
 * list closes, so the button shows how many are ticked and they are named beside it.
 */
export function LocationFilter({
  options,
  selected,
  onChange,
}: {
  options: { name: string; count: number }[];
  selected: string[];
  onChange: (selected: string[]) => void;
}) {
  const buttonRef = useRef<HTMLButtonElement>(null);
  const names = options.map((option) => option.name).filter((name) => selected.includes(name));
  const count = names.length;

  return (
    <>
      <Popover>
        <PopoverTrigger
          ref={buttonRef}
          title="Filter by location"
          aria-label={count ? `Filter by location, ${count} selected` : "Filter by location"}
          className={cn(
            "relative grid size-[42px] shrink-0 cursor-pointer place-items-center rounded-[4px] border border-slate-400 bg-white hover:border-brand hover:bg-slate-100 data-[state=open]:border-brand data-[state=open]:bg-slate-100",
            focusRing,
          )}
        >
          <Settings2 className="size-[22px]" aria-hidden />
          {count > 0 && (
            <span
              aria-hidden
              className="absolute -right-2 -top-2 h-5 min-w-5 rounded-full bg-brand text-[13px] font-bold leading-5 text-white"
            >
              {count}
            </span>
          )}
        </PopoverTrigger>
        <PopoverContent
          align="start"
          sideOffset={6}
          collisionPadding={16}
          aria-label="Location filter"
          className="w-[min(280px,calc(100vw-32px))] rounded-[6px] border-slate-300 bg-white px-0 pb-1.5 pt-2.5 font-sans text-ink motion-reduce:animate-none"
        >
          <fieldset>
            <legend className="px-4 pb-1 font-bold">Location</legend>
            {options.map((option) => (
              <label
                key={option.name}
                className="flex cursor-pointer items-center gap-3 px-4 py-2 hover:bg-slate-100"
              >
                <input
                  type="checkbox"
                  checked={selected.includes(option.name)}
                  onChange={(event) =>
                    onChange(
                      event.target.checked
                        ? [...selected, option.name]
                        : selected.filter((name) => name !== option.name),
                    )
                  }
                  className={cn("size-[18px] accent-brand", focusRing)}
                />
                {option.name}
                <span className="ml-auto text-slate-600">{option.count}</span>
              </label>
            ))}
          </fieldset>
          <div className="mt-1.5 border-t border-slate-300 px-4 pb-0.5 pt-2">
            {/* aria-disabled rather than disabled, so keyboard focus stays put after clearing. */}
            <button
              type="button"
              aria-disabled={count === 0}
              onClick={() => onChange([])}
              className={cn(
                "cursor-pointer text-brand-dark underline aria-disabled:cursor-default aria-disabled:text-slate-500 aria-disabled:no-underline",
                focusRing,
              )}
            >
              Clear
            </button>
          </div>
        </PopoverContent>
      </Popover>

      {count > 0 && (
        <p className="flex w-full flex-wrap gap-x-3 text-[15px] md:ml-2 md:w-auto">
          <span>{names.join(", ")}</span>
          <button
            type="button"
            aria-label="Clear location filter"
            onClick={() => {
              onChange([]);
              buttonRef.current?.focus();
            }}
            className={cn("cursor-pointer text-brand-dark underline", focusRing)}
          >
            Clear
          </button>
        </p>
      )}
    </>
  );
}
