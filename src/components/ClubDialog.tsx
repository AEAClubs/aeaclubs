import * as DialogPrimitive from "@radix-ui/react-dialog";
import { useRef } from "react";
import {
  Dialog,
  DialogClose,
  DialogDescription,
  DialogOverlay,
  DialogPortal,
  DialogTitle,
} from "@/components/ui/dialog";
import { CONTACT_EMAIL, clubSlug, mailto, type Club } from "@/data/aea";

/** A club's details: a centred card on wide screens, a bottom sheet on phones. */
export function ClubDialog({
  club,
  onClose,
  onReturnFocus,
}: {
  club: Club | undefined;
  onClose: () => void;
  onReturnFocus: () => void;
}) {
  const titleRef = useRef<HTMLHeadingElement>(null);

  return (
    <Dialog
      open={club !== undefined}
      onOpenChange={(open) => {
        if (!open) onClose();
      }}
    >
      {club && (
        <DialogPortal>
          <DialogOverlay className="bg-[rgb(16_26_44/0.55)] data-[state=closed]:animate-none" />
          <DialogPrimitive.Content
            onOpenAutoFocus={(event) => {
              event.preventDefault();
              titleRef.current?.focus();
            }}
            onCloseAutoFocus={(event) => {
              event.preventDefault();
              onReturnFocus();
            }}
            className="fixed inset-x-0 bottom-0 z-50 flex max-h-[90dvh] flex-col overflow-hidden rounded-t-[10px] bg-white font-sans text-ink shadow-[0_18px_50px_rgb(10_18_32/0.3)] data-[state=open]:animate-in data-[state=open]:fade-in-0 data-[state=open]:slide-in-from-bottom-2 motion-reduce:data-[state=open]:animate-none md:inset-x-auto md:bottom-auto md:left-1/2 md:top-1/2 md:max-h-[min(86vh,760px)] md:w-[min(560px,calc(100vw-32px))] md:-translate-x-1/2 md:-translate-y-1/2 md:rounded-[6px]"
          >
            <div className="flex items-start gap-4 border-b-4 border-brand px-4 pb-4 pt-6 md:px-7">
              <div className="min-w-0 flex-1">
                <p className="mb-0.5 text-[15px] text-slate-600">{club.site}</p>
                <DialogTitle
                  ref={titleRef}
                  tabIndex={-1}
                  className="text-[28px] font-bold leading-tight tracking-normal outline-none"
                >
                  {club.name}
                </DialogTitle>
              </div>
              <DialogClose
                aria-label="Close"
                className="size-9 shrink-0 cursor-pointer rounded-[4px] border border-slate-300 text-[22px] leading-none focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-brand"
              >
                ×
              </DialogClose>
            </div>

            <div className="overflow-y-auto px-4 py-5 md:px-7">
              <DialogDescription className="text-[17px] leading-[1.55] text-ink">
                {club.about}
              </DialogDescription>
              <h3 className="mb-1 mt-6 text-base font-bold">Officers</h3>
              {club.officers.length > 0 ? (
                <dl>
                  {club.officers.map(([role, name]) => (
                    <div
                      key={`${role}-${name}`}
                      className="grid grid-cols-2 gap-3 border-b border-slate-300 py-2"
                    >
                      <dt className="text-slate-600">{role}</dt>
                      <dd className="font-semibold">{name}</dd>
                    </div>
                  ))}
                </dl>
              ) : (
                <p className="text-slate-600">No officers listed yet.</p>
              )}
            </div>

            <div className="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-slate-300 px-4 pb-5 pt-4 md:px-7">
              <a
                href={mailto(CONTACT_EMAIL, `Interested in ${club.name}`)}
                className="w-full rounded-[4px] bg-brand px-4.5 py-2.5 text-center font-semibold text-white hover:bg-brand-dark focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-brand md:w-auto"
              >
                Email about joining
              </a>
              <a
                href={`/clubs/${clubSlug(club)}`}
                className="font-semibold text-brand-dark underline decoration-1 underline-offset-4 hover:text-brand focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-brand"
              >
                View club page
              </a>
            </div>
          </DialogPrimitive.Content>
        </DialogPortal>
      )}
    </Dialog>
  );
}
