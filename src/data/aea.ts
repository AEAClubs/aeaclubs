import photoAstronomy from "@/assets/photo-astronomy.jpg";
import photoCoffee from "@/assets/photo-coffee.jpg";
import photoFoodDrive from "@/assets/photo-food-drive.jpg";
import photoHike from "@/assets/photo-hike.jpg";
import photoParty from "@/assets/photo-party.jpg";
import photoProject from "@/assets/photo-project.jpg";
import photoRocketLaunch from "@/assets/photo-rocket-launch.jpg";
import photoRunners from "@/assets/photo-runners.jpg";
import photoSports from "@/assets/photo-sports.jpg";
import photoStargaze from "@/assets/photo-stargaze.jpg";

export const CONTACT_EMAIL = "contactaea@aero.org";

export function mailto(to: string, subject?: string, body?: string) {
  const params = [
    subject ? `subject=${encodeURIComponent(subject)}` : "",
    body ? `body=${encodeURIComponent(body)}` : "",
  ].filter(Boolean);
  return `mailto:${to}${params.length ? `?${params.join("&")}` : ""}`;
}

export const heroImage = photoProject;

// ---------------------------------------------------------------------------
// Events. `date` is yyyy-MM-dd and times are 24-hour HH:mm, so the calendar can
// sort and place them without parsing display strings.
// ---------------------------------------------------------------------------

export type AeaEvent = {
  id: string;
  date: string;
  start: string;
  end?: string;
  title: string;
  club: string;
  location: string;
  details: string;
};

export const events: AeaEvent[] = [
  {
    id: "fall-food-drive",
    date: "2026-09-08",
    start: "11:00",
    end: "13:00",
    title: "Fall Food Drive",
    club: "Community Volunteers",
    location: "Building 120 Lobby",
    details: "Drop off canned goods and pantry staples, or stay and help sort donations.",
  },
  {
    id: "photo-walk",
    date: "2026-09-12",
    start: "17:30",
    end: "19:00",
    title: "Photo Walk: Golden Hour",
    club: "AEA",
    location: "Main Lobby",
    details: "A relaxed walk around campus at golden hour. Any camera or phone is welcome.",
  },
  {
    id: "launch-day-sep",
    date: "2026-09-19",
    start: "09:00",
    end: "12:00",
    title: "Launch Day",
    club: "Rocketry Club",
    location: "South Field",
    details: "Bring a rocket or just come watch. Families welcome.",
  },
  {
    id: "board-games-sep-24",
    date: "2026-09-24",
    start: "17:00",
    end: "19:00",
    title: "Board Game Night",
    club: "Board Game Night",
    location: "Cafeteria annex",
    details: "Strategy games, party games, and the trivia league. Snacks provided.",
  },
  {
    id: "group-hike-oct",
    date: "2026-10-03",
    start: "08:00",
    end: "14:00",
    title: "Peak Trail Group Hike",
    club: "Hiking & Outdoors",
    location: "Carpool from Lot C",
    details: "A moderate day hike. Bring water, lunch, and sturdy shoes.",
  },
  {
    id: "board-games-oct-08",
    date: "2026-10-08",
    start: "17:00",
    end: "19:00",
    title: "Board Game Night",
    club: "Board Game Night",
    location: "Cafeteria annex",
    details: "Strategy games, party games, and the trivia league. Snacks provided.",
  },
  {
    id: "group-ride-oct",
    date: "2026-10-10",
    start: "07:00",
    end: "10:00",
    title: "Saturday Group Ride",
    club: "Cycling Club",
    location: "Main gate",
    details: "A no-drop road ride with a coffee stop halfway.",
  },
  {
    id: "chess-ladder",
    date: "2026-10-13",
    start: "12:00",
    end: "13:00",
    title: "Fall Chess Ladder Kickoff",
    club: "Chess Club",
    location: "Library commons",
    details: "Sign up for the fall ladder and play your first round.",
  },
  {
    id: "launch-day-oct",
    date: "2026-10-17",
    start: "09:00",
    end: "12:00",
    title: "Launch Day",
    club: "Rocketry Club",
    location: "South Field",
    details: "Bring a rocket or just come watch. Families welcome.",
  },
  {
    id: "board-games-oct-22",
    date: "2026-10-22",
    start: "17:00",
    end: "19:00",
    title: "Board Game Night",
    club: "Board Game Night",
    location: "Cafeteria annex",
    details: "Strategy games, party games, and the trivia league. Snacks provided.",
  },
  {
    id: "star-party-oct",
    date: "2026-10-22",
    start: "20:00",
    end: "22:00",
    title: "Star Party",
    club: "Astronomy Society",
    location: "Observation Deck",
    details: "Telescopes provided. Dress warmly.",
  },
  {
    id: "board-games-nov-05",
    date: "2026-11-05",
    start: "17:00",
    end: "19:00",
    title: "Board Game Night",
    club: "Board Game Night",
    location: "Cafeteria annex",
    details: "Strategy games, party games, and the trivia league. Snacks provided.",
  },
  {
    id: "neighborhood-cleanup",
    date: "2026-11-14",
    start: "09:00",
    end: "12:00",
    title: "Neighborhood Cleanup",
    club: "Community Volunteers",
    location: "Meet at the Main gate",
    details: "Gloves, bags, and grabbers provided.",
  },
  {
    id: "board-games-nov-19",
    date: "2026-11-19",
    start: "17:00",
    end: "19:00",
    title: "Board Game Night",
    club: "Board Game Night",
    location: "Cafeteria annex",
    details: "Strategy games, party games, and the trivia league. Snacks provided.",
  },
];

// ---------------------------------------------------------------------------
<<<<<<< HEAD
// Clubs. `email` is optional; clubs without one route to the AEA inbox.
// ---------------------------------------------------------------------------

export const clubCategories = ["Social", "Technical", "Wellness", "Community"] as const;
export type ClubCategory = (typeof clubCategories)[number];

export type Club = {
  name: string;
  category: ClubCategory;
  description: string;
  schedule: string;
  contact: string;
  email?: string;
  image?: string;
};

export const clubs: Club[] = [
  {
    name: "AEA Running Club",
    category: "Wellness",
    description: "Weekly group runs around campus and training plans for local races.",
    schedule: "Tuesdays & Thursdays, 11:45 AM — Fitness center",
    contact: "Sarah Mitchell",
    image: photoRunners,
  },
  {
    name: "Astronomy Society",
    category: "Technical",
    description: "Monthly star parties, telescope loans, and astrophotography talks.",
    schedule: "New moon weekends — see calendar",
    contact: "Priya Raman",
    image: photoAstronomy,
  },
  {
    name: "Board Game Night",
    category: "Social",
    description: "Strategy, party games, and a very competitive trivia league. Snacks provided.",
    schedule: "Every other Thursday, 5:00 PM — Cafeteria annex",
    contact: "Tomás Rivera",
  },
  {
    name: "Chess Club",
    category: "Social",
    description: "Casual games, ladder tournaments, and an annual company championship.",
    schedule: "Tuesdays, 12:00 PM — Library commons",
    contact: "Ibrahim Khan",
  },
  {
    name: "Coffee & Conversation",
    category: "Social",
    description: "An easy, low-key way to meet people outside your program. Drop in anytime.",
    schedule: "Wednesdays, 3:00 PM — Building 120 Lounge",
    contact: "Elena Ortiz",
    image: photoCoffee,
  },
  {
    name: "Community Volunteers",
    category: "Community",
    description: "Food drives, STEM mentoring, and neighborhood cleanups across the year.",
    schedule: "Monthly service days — see calendar",
    contact: "Sam Nguyen",
    image: photoFoodDrive,
  },
  {
    name: "Cycling Club",
    category: "Wellness",
    description: "Road and gravel rides, plus a bike-to-work mentoring program.",
    schedule: "Saturdays, 7:00 AM — Main gate",
    contact: "Kevin Park",
  },
  {
    name: "Hiking & Outdoors",
    category: "Wellness",
    description: "Weekend day hikes, seasonal camping trips, and gear swaps.",
    schedule: "Monthly weekend hikes — see calendar",
    contact: "Jordan Fields",
  },
  {
    name: "Rocketry Club",
    category: "Technical",
    description:
      "Design, build, and launch small-scale rockets with fellow enthusiasts. All experience levels welcome.",
    schedule: "Monthly launches — see calendar",
    contact: "Marcus Chen",
    image: photoRocketLaunch,
=======
// Clubs, from the AEA club information survey. The site and this repository are
// public, so leave out email addresses and building or room names.
// ---------------------------------------------------------------------------

export type Club = {
  name: string;
  /** Each different value becomes a choice in the Clubs page's location filter. */
  site: string;
  /** One line for the directory list. */
  summary: string;
  /** Longer description for the club's pop-up card. */
  about: string;
  /** [role, name] pairs in the order shown. Leave vacant roles out. */
  officers: [role: string, name: string][];
};

/** Used for a club's link, e.g. /clubs#book-club. */
export function clubSlug(club: Club) {
  return club.name
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-|-$/g, "");
}

export const clubs: Club[] = [
  {
    name: "Aero FC (Soccer Club)",
    site: "ATC",
    summary: "Soccer for all levels, from pickup games to leagues.",
    about:
      "Soccer for all levels, from pickup games to league and intramural teams, plus watch parties for major matches. Summer interns can join the competitive team.",
    officers: [
      ["President", "William Chavez"],
      ["Vice President", "Kaitlin Harpenau"],
      ["Treasurer", "Alex Harpenau"],
    ],
  },
  {
    name: "Aerospace Career Development Club",
    site: "Multiple sites",
    summary: "Networking, knowledge sharing and career growth.",
    about:
      "A forum to network, socialize, share knowledge, plan career paths and learn about the company, the industry and the local community.",
    officers: [
      ["President", "Cameron Martus"],
      ["Treasurer", "Rina Onishi"],
      ["Chief of Staff", "Lynda Chrisco"],
      ["Social Chair, Colorado", "Ian Naple"],
    ],
  },
  {
    name: "Aerospace Holiday Gift Drive",
    site: "Multiple sites",
    summary: "Support the local community through the annual gift drive.",
    about:
      "Gives employees a way to support their local community by contributing to the annual holiday gift drive.",
    officers: [
      ["President", "Laura Miramontes"],
      ["Vice President", "Kasi Veliz"],
      ["Treasurer", "Angela Farmer"],
      ["Secretary", "Mattie Germann"],
    ],
  },
  {
    name: "Aerospace Musicians Network",
    site: "ATC",
    summary: "Musicians collaborating, including a jazz band.",
    about:
      "Brings musicians together to collaborate and learn. Many members play in the jazz band, which meets once or twice a week and performs at Aerospace events each year.",
    officers: [
      ["President", "Brian Tung"],
      ["Treasurer", "Daniel Winton"],
    ],
  },
  {
    name: "Aerospace Players",
    site: "ATC",
    summary: "Musicals and live shows since 1988.",
    about:
      "Formed in 1988 so that employees of Aerospace and Los Angeles Air Force Base, their friends and families can take part in the lively arts. The club has produced more than 40 full-length musicals, and a show typically draws 1,500 people over two weekends.",
    officers: [
      ["President", "Katie MacDonald"],
      ["Vice President", "Chuck Gustafson"],
      ["Treasurer", "Kelly Gov"],
      ["Secretary", "Susan Tabak"],
    ],
  },
  {
    name: "Aerospace Retirees Club",
    site: "Multiple sites",
    summary: "Keeps retirees in touch with colleagues and the company.",
    about:
      "Keeps retired employees in touch with former colleagues and the company, with webinars, online get-togethers, a newsletter twice a year and in-person events in Los Angeles, Colorado Springs, the D.C. area and Florida.",
    officers: [
      ["President", "Carl Scheerer"],
      ["Vice President", "Harlan Bittner"],
      ["Treasurer", "Irv Jones"],
      ["Membership", "Marsha Weiskopf"],
      ["Newsletter", "Mike Campbell"],
    ],
  },
  {
    name: "Aerospace Softball Club (East)",
    site: "Chantilly",
    summary: "Casual co-ed league play in Fairfax County.",
    about:
      "Casual, co-ed, beginner-friendly softball in a Fairfax County league during spring and summer.",
    officers: [["President", "Joshua Braverman"]],
  },
  {
    name: "Aerospace Swap Meet",
    site: "Multiple sites",
    summary: "Sell, swap or give away secondhand items with coworkers.",
    about:
      "A Teams group where employees post secondhand items to sell, swap or give away, and can hand them off at work instead of meeting strangers.",
    officers: [
      ["President", "Seraina Murphy"],
      ["Treasurer", "Paul Panetta"],
    ],
  },
  {
    name: "Aerovision Toastmasters",
    site: "ATC",
    summary: "Public speaking practice, Wednesdays at noon.",
    about:
      "Practice formal presentations, impromptu speaking, critical listening and running meetings. Meets Wednesdays from noon to 1pm, in person and on Zoom.",
    officers: [
      ["President", "Yoann Tagro"],
      ["Vice President", "Ed Fong"],
      ["Treasurer", "Kent Chiu"],
      ["VP Membership", "James Paget"],
      ["VP Public Relations", "Susan Ruth"],
      ["Secretary", "Raul Orozco"],
      ["Sergeant-at-Arms", "Ed Fong"],
    ],
  },
  {
    name: "Amateur Radio Club",
    site: "ATC",
    summary: "Ham radio events and club radio stations.",
    about: "Coordinates ham radio events and looks after the club's radio stations and repeater.",
    officers: [
      ["President", "Kyle Logue"],
      ["Vice President", "Ed Holland"],
      ["Treasurer", "Eric Belle"],
      ["Secretary", "Ed Holland"],
      ["Advisor", "Kirk Crawford"],
      ["Advisor", "Tom Fagan"],
    ],
  },
  {
    name: "Astronomy Club",
    site: "Multiple sites",
    summary: "Star parties, observing trips and telescopes to borrow.",
    about:
      "Runs an annual observing trip to Mt. Wilson, quarterly star-watching nights, yearly camping trips with telescopes and monthly astronomy videos. Members can borrow telescopes, binoculars, cameras and filters.",
    officers: [
      ["President", "Jason Fields"],
      ["Vice President", "Alexandra Gruson"],
      ["Treasurer", "Eric Belle"],
      ["Secretary", "Alexandra Olano"],
      ["Librarian", "Edith Leund"],
      ["Equipment Manager", "Cameron Martus"],
      ["Colorado Springs Representative", "Alex Thompson"],
      ["Chantilly Representative", "Katharine Losincy"],
    ],
  },
  {
    name: "Basketball",
    site: "ATC",
    summary: "Pickup games and intramural competition.",
    about:
      "Informal pickup games at the Los Angeles Air Force Base fitness center, plus base intramurals and events such as the Aerospace Summer Games.",
    officers: [
      ["President", "Mike Moore"],
      ["Treasurer", "Rolf Bohman"],
    ],
  },
  {
    name: "Book Club",
    site: "ATC",
    summary: "A monthly discussion of a chosen book.",
    about:
      "Meets monthly to discuss a book chosen in advance, and shares news of literary events, including club outings.",
    officers: [
      ["President", "Karyn Zafran"],
      ["Vice President", "Adam Glover"],
      ["Treasurer", "Allison Wong"],
    ],
  },
  {
    name: "Colorado Music and Dance Club",
    site: "Colorado Springs",
    summary: "Concerts, music events and dance lessons.",
    about: "Goes to concerts, music events and dance lessons together.",
    officers: [
      ["President", "Laura Ebat"],
      ["Vice President", "Lucy Waite"],
      ["Treasurer", "Jenny Risk"],
      ["Admin Coordinator", "Audra Padilla"],
    ],
  },
  {
    name: "COS Board Game Club",
    site: "Colorado Springs",
    summary: "Three regular board game events a month.",
    about:
      "Runs board game events around Colorado Springs, including three regular ones every month.",
    officers: [
      ["President", "Devin Bunce"],
      ["Vice President", "Caleb Lampen"],
      ["Treasurer", "Peter Grubb"],
      ["Secretary", "Steven Kreyche"],
    ],
  },
  {
    name: "COS Outdoors Club",
    site: "Colorado Springs",
    summary: "Hiking, camping, skiing and shared gear.",
    about:
      "Organizes hiking, camping, skiing and other trips, shares outdoor know-how and keeps gear for members to use.",
    officers: [
      ["President", "Laura Vannozzi"],
      ["Vice President", "Olivia McLaurin"],
      ["Treasurer", "Gina Staimer"],
      ["Secretary", "Gavin Combs"],
    ],
  },
  {
    name: "COS Radio Club",
    site: "Colorado Springs",
    summary: "Amateur radio and STEM activities with students.",
    about:
      "Amateur radio for hobby and social use, along with science and engineering activities with local students.",
    officers: [
      ["President", "Sarah Ostapchuk"],
      ["Vice President", "Julie Damme"],
      ["Treasurer", "Chris Riley"],
      ["Secretary", "Ron Jackson"],
    ],
  },
  {
    name: "Cycling Club",
    site: "ATC",
    summary: "Speakers, after-work rides, tool loans and club kits.",
    about:
      "Meets about four times a year with guest speakers, works with the company on bike commuting, lends travel cases and specialty tools, manages the Aerospace cycling kit store and organizes after-work rides.",
    officers: [
      ["President", "Edward Carolipio"],
      ["Vice President", "Dale Schroeder"],
      ["Treasurer", "Doug Enright"],
    ],
  },
  {
    name: "Dance Club",
    site: "Other location",
    summary: "Beginner dance classes in three styles each year.",
    about:
      "Hosts beginner dance classes in three styles each year, chosen by popular vote, with eight to ten lessons per style. Guests are welcome.",
    officers: [
      ["President", "Nathan Schilling"],
      ["Treasurer", "Kim Pham"],
      ["Director of Communications", "Paris Acosta"],
    ],
  },
  {
    name: "Disney Club",
    site: "ATC",
    summary: "Park trips, pin trading, movies and shows.",
    about:
      "A friendly, inclusive space for Disney fans to talk about park visits, pin trading, movies, shows and more.",
    officers: [
      ["President", "Lauren Gandara"],
      ["Vice President", "Marlyn Diaz"],
      ["Treasurer", "Katy Veliz"],
      ["Officer", "Natalia Nguyen"],
    ],
  },
  {
    name: "DIY Club",
    site: "ATC",
    summary: "Borrow tools for home and car projects.",
    about:
      "Combines the former Home Improvement and Car clubs, with a large tool inventory members can borrow for home and car projects.",
    officers: [
      ["President", "Scott Szogas"],
      ["Vice President", "Leon Gurevich"],
      ["Treasurer", "Marco Bacaloni"],
    ],
  },
  {
    name: "East Coast Board Game Club",
    site: "Chantilly",
    summary: "Regular game sessions and a library of games to borrow.",
    about:
      "Meets regularly to play board games in the Chantilly, Virginia area and keeps a library of games members can borrow.",
    officers: [
      ["President", "Frank Pisano"],
      ["Vice President", "Ken Church"],
      ["Treasurer", "Nicolas Chapman"],
      ["Member at Large", "Matt Gypson"],
    ],
  },
  {
    name: "Gaming Club",
    site: "ATC",
    summary: "Weekly lunch-hour board games and game loans.",
    about:
      "Social board gaming, including a weekly lunch-hour get-together, and a collection of games members can borrow.",
    officers: [
      ["President", "John Schilling"],
      ["Treasurer", "Cesar Rodriguez"],
      ["Secretary", "Kyle Logue"],
      ["At Large", "Jason Zheng"],
    ],
  },
  {
    name: "Gardening Club",
    site: "ATC",
    summary: "Plant and seed swaps and growing advice.",
    about:
      "A community of indoor and outdoor gardeners who share plants, seeds, cuttings and advice.",
    officers: [
      ["President", "Rebecca Glick"],
      ["Treasurer", "Brandi Lemon"],
    ],
  },
  {
    name: "Genealogy Club",
    site: "Multiple sites",
    summary: "Research your family story at any experience level.",
    about:
      "For anyone discovering their family story. All levels of experience are welcome, and research is open to every nationality and place.",
    officers: [
      ["President", "Walter Sturrock"],
      ["Vice President", "Roseanne Villalobos"],
      ["Treasurer", "Lisa Neufeld"],
      ["Webmaster", "Daniel Plaster"],
      ["Librarian", "Debbi Johnson"],
    ],
  },
  {
    name: "Gun and Marksmanship",
    site: "ATC",
    summary: "Shooting sports events for members and families.",
    about:
      "Organizes shooting sports events for members and their families, with a chance to socialize with coworkers outside of work.",
    officers: [
      ["President", "Bradley Wong"],
      ["Treasurer", "Cameron Purcell"],
    ],
  },
  {
    name: "Hockey Club",
    site: "ATC",
    summary: "Play on a local team or catch NHL games together.",
    about:
      "Connects hockey fans. Supports a local team made up mostly of Aerospace employees and joins community outings such as NHL games.",
    officers: [
      ["President", "Jared Lang"],
      ["Treasurer", "Jeff Lang"],
    ],
  },
  {
    name: "LEGO Club",
    site: "Chantilly",
    summary: "Check out LEGO sets and build at home.",
    about: "Lends LEGO sets that members check out and take home to build with family and friends.",
    officers: [
      ["President", "Stephen Redman"],
      ["Vice President", "Vincent Laorenza"],
      ["Treasurer", "Jon Shields"],
      ["Secretary", "Phil Slingerland"],
    ],
  },
  {
    name: "Outdoors Club",
    site: "ATC",
    summary: "Santa Monica Mountains hikes, followed by pizza.",
    about:
      "Hikes the Santa Monica Mountains, in the mornings during cooler months and late afternoons in warmer ones. Pizza after the hike is the tradition.",
    officers: [],
  },
  {
    name: "Rafting and Kayaking Club (River Dogs)",
    site: "Colorado Springs",
    summary: "Rafting, kayaking and paddle boarding in Colorado.",
    about:
      "Whitewater rafting, kayaking and stand-up paddle boarding from mid-May to mid-September. Monthly meetings, outings on Colorado waterways, boat and board loans, and training with the Air Force Academy's outdoor program.",
    officers: [
      ["President", "Craig Mahan"],
      ["Vice President", "Brent Bell"],
    ],
  },
  {
    name: "Scuba Club",
    site: "ATC",
    summary: "Scuba diving trips and related activities.",
    about: "Organizes scuba diving trips and related activities.",
    officers: [
      ["President", "Eric Frasco"],
      ["Vice President", "Bernard Jefferson"],
      ["Treasurer", "Joshua Stewart"],
      ["Secretary", "Andrew Feistel"],
    ],
  },
  {
    name: "Ski and Board Club",
    site: "ATC",
    summary: "Mammoth trips, a big annual trip and social events.",
    about:
      "Skiing, snowboarding and socializing. Several Mammoth trips each year, usually with a bus from the South Bay, plus a week-long or longer trip somewhere new in the world, happy hours, an annual banquet and a picnic.",
    officers: [
      ["President", "Susan Hastings"],
      ["Ski Vice President", "Keith Leavitt"],
      ["Social Vice President", "Brenda-Jean Shephard"],
      ["Treasurer", "Andy Dawdy"],
      ["Secretary", "Adina Matache"],
      ["Super Trip Leader", "Rose Leavitt"],
      ["Webmaster", "Brian Koester"],
    ],
  },
  {
    name: "Softball East",
    site: "ATC",
    summary: "Co-ed summer softball for all skill levels.",
    about:
      "Co-ed softball for players of all skill levels during the summer season, focused on teamwork, fun and friendly competition.",
    officers: [
      ["President", "Shawne Raiford"],
      ["Treasurer", "Keith Kim"],
    ],
  },
  {
    name: "Table Tennis Club",
    site: "ATC",
    summary: "Singles, doubles and a company-wide tournament.",
    about:
      "Singles and doubles on campus, an annual company-wide tournament, training and club equipment.",
    officers: [
      ["President", "Christopher Sagrillo"],
      ["Treasurer", "Filip Rysanek"],
    ],
  },
  {
    name: "Toastmasters Club 401",
    site: "Multiple sites",
    summary: "Build public speaking and leadership skills.",
    about:
      "A Toastmasters International club for building public speaking and leadership skills in a friendly setting with plenty of feedback.",
    officers: [
      ["President", "Anil Agrawal"],
      ["Vice President", "Susan Ruth"],
      ["Treasurer", "Neal Chaudhary"],
    ],
  },
  {
    name: "Track Club",
    site: "Multiple sites",
    summary: "Track meets, road races and recreational running.",
    about:
      "For anyone who competes in track meets and road races or just runs for fun, with team training, goal setting, injury prevention tips and performance records.",
    officers: [
      ["President", "Brian Gore"],
      ["Treasurer", "Robert Davis"],
      ["Secretary", "David Norwood"],
    ],
>>>>>>> 967f5498f33f25a7511b0136a5e5697191a3d16a
  },
];

// ---------------------------------------------------------------------------
// Officers and directors. Everyone is reached through the AEA inbox.
// ---------------------------------------------------------------------------

export type BoardMember = {
  name: string;
  role: string;
  quote: string;
};

export const officers: BoardMember[] = [
  {
    name: "Marisol Vega",
    role: "President",
    quote: "AEA is where I met half the people I now call friends here.",
  },
  {
    name: "Daniel Okafor",
    role: "Vice President",
    quote: "If you have an idea for a club, bring it to us. We'll help you start it.",
  },
  {
    name: "Hannah Liu",
    role: "Secretary",
    quote: "Every event on our calendar started as somebody's good idea.",
  },
  {
    name: "Robert Chen",
    role: "Treasurer",
    quote: "We make sure every dollar goes back into the community.",
  },
];

export const directors: BoardMember[] = [
  {
    name: "Alicia Moreno",
    role: "Director, Membership",
    quote: "New here? Come find me — I'll introduce you around.",
  },
  {
    name: "Greg Salinas",
    role: "Director, Events",
    quote: "The picnic is my favorite day of the year, every year.",
  },
  {
    name: "Nina Patel",
    role: "Director, Communications",
    quote: "Tell us what you want to see and we'll get the word out.",
  },
  {
    name: "Frank Delgado",
    role: "Director, Community Outreach",
    quote: "Serving our neighbors is the best part of this job.",
  },
];

// ---------------------------------------------------------------------------
// Documents. There are no files yet, so each one is requested by email.
// ---------------------------------------------------------------------------

export type AeaDocument = {
  title: string;
  description: string;
  category: "Bylaws" | "Forms" | "Minutes" | "Guides";
  updated: string;
};

export const documents: AeaDocument[] = [
  {
    title: "Board Meeting Minutes — July 2026",
    description: "Summary of decisions and club updates.",
    category: "Minutes",
    updated: "July 14, 2026",
  },
  {
    title: "Board Meeting Minutes — June 2026",
    description: "Summary of decisions and club updates.",
    category: "Minutes",
    updated: "June 9, 2026",
  },
  {
    title: "Club Leader Handbook",
    description: "Everything you need to run a club: planning, promotion, and reporting.",
    category: "Guides",
    updated: "June 2026",
  },
  {
    title: "Event Reimbursement Request",
    description: "Submit receipts and budget details for approved club event spending.",
    category: "Forms",
    updated: "April 2026",
  },
  {
    title: "New Club Charter Application",
    description: "Propose and register a new club, including sponsor requirements.",
    category: "Forms",
    updated: "March 2026",
  },
  {
    title: "AEA Bylaws",
    description: "Governing rules, membership terms, and election procedures for the association.",
    category: "Bylaws",
    updated: "January 2026",
  },
];

// ---------------------------------------------------------------------------
// Photos. `wide` photos span two columns on the gallery grid.
// ---------------------------------------------------------------------------

export type Photo = { src: string; caption: string; wide?: boolean };

export const photos: Photo[] = [
  { src: photoCoffee, caption: "Coffee & Conversation" },
  { src: photoRunners, caption: "AEA Running Club fall run" },
  { src: photoRocketLaunch, caption: "Rocketry Club launch day" },
  { src: photoParty, caption: "Anniversary celebration", wide: true },
  { src: photoFoodDrive, caption: "Community food drive" },
  { src: photoAstronomy, caption: "Astronomy Society star party" },
  { src: photoHike, caption: "Hiking & Outdoors spring hike", wide: true },
  { src: photoSports, caption: "Company softball game" },
  { src: photoStargaze, caption: "Stargazing night" },
  { src: photoProject, caption: "Rocketry Club build night" },
];
