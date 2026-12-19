<?php

/*
| Open-source projects I build. Add a new entry here and it appears in the homepage section,
| the /open-source index, its own /open-source/{slug} details page and the sitemap.
*/
return [
    'crewmind' => [
        'name' => 'Crewmind',
        'slug' => 'crewmind',
        'repo_url' => 'https://github.com/aliyanfaisal/crewmind',
        'category' => 'AI Coding Tools · Team Memory',
        'tagline' => 'Shared team memory for AI coding assistants.',
        'summary' => 'GitHub syncs your code. Crewmind syncs the why behind it: decisions, constraints and work in progress, saved as short notes inside your own Git repository. In early development, with delivery to AI assistants and encryption still to come.',
        'description' => 'Crewmind is an open-source command-line tool designed and built by Aliyan Faisal that keeps a team\'s decisions, constraints and work in progress as short notes in a hidden ref of its own Git repository. It is in early development; AI assistant integration and encryption are planned.',
        'status' => 'Open source · MIT · Early development',
        'license' => 'MIT',
        'requires' => 'Node.js 22.13+ and Git',
        'language' => 'TypeScript',
        'network' => 'Only your own Git remote',
        'stack' => ['TypeScript', 'Node.js', 'Git', 'SQLite', 'pnpm monorepo', 'Zod', 'Commander', 'Vitest'],

        'highlights' => [
            ['No server, no account', 'Notes live in a hidden Git ref in your own repository and sync with the Git credentials you already use.'],
            ['Invisible to your workflow', 'The ref is not a branch. Clones, pulls and CI do not fetch it, and your working tree, branches and .gitignore are not touched.'],
            ['Notes travel with code', 'A note is released only after the commit it describes is pushed, so nobody reads about work they cannot see yet.'],
            ['Offline and concurrent sync', 'Notes queue until the next sync. Two people can push at the same moment and neither note is lost.'],
            ['Structured notes', 'Decisions, constraints, issues, changes, handoffs and general notes. A newer note can replace an older one.'],
            ['Local index', 'A SQLite index on your machine lets you list and read the team\'s decisions offline.'],
        ],

        'install' => [
            'git clone https://github.com/aliyanfaisal/crewmind.git',
            'cd crewmind && corepack enable pnpm && pnpm install && pnpm build',
            'alias crewmind="node $PWD/packages/cli/dist/index.js"',
        ],
        'install_note' => 'Pre-release: notes are not encrypted yet, so try it only on a private test repository.',
        'try' => 'crewmind init',

        'commands' => [
            ['crewmind init', 'Create or join the team memory for a repository.', false],
            ['crewmind note <text>', 'Save a decision, constraint, issue, change, handoff or note.', false],
            ['crewmind sync', 'Send released notes and fetch the team\'s.', false],
            ['crewmind status', 'Show what is queued, waiting for a push, or synced.', false],
            ['crewmind decisions', 'List active decisions.', false],
            ['crewmind show <id>', 'Show one note in full.', false],
            ['crewmind reindex', 'Rebuild the local index from the hidden ref.', false],
        ],

        'how_it_works' => [
            ['Git as the database', 'Commits are built with low-level Git plumbing in a separate bare cache, so the developer\'s checkout is never modified.'],
            ['Conflict-free by design', 'One immutable file per note, so concurrent writes never clash.'],
            ['Publish gate', 'A note waits on your machine until the remote branch contains a commit made after it.'],
            ['Untrusted input', 'Everything read from the remote is validated before it is stored.'],
            ['Tested across platforms', 'Tests run on Linux, macOS and Windows, including concurrent pushes against a real Git remote.'],
        ],

        'roadmap' => [
            'Secret and personal data scanner, with review before anything is shared.',
            'Ranking that picks the notes relevant to the task at hand.',
            'MCP server and hooks for Claude Code, Cursor and Windsurf.',
            'End-to-end encryption, signed notes and team membership.',
            'Decision Conflict Radar: warns an AI assistant before it contradicts a teammate\'s decision.',
        ],
        'roadmap_note' => 'Not available yet. These are the planned next stages.',
    ],
];
