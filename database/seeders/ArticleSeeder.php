<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $stories = [
            [
                'title' => 'The future of Philippine aerospace starts with us.',
                'excerpt' => 'Big ideas. Shared experience. A community looking forward. Exploring what we can build when aerospace engineers come together.',
                'category' => 'society-news',
                'image' => 'images/above-the-clouds.jpg',
                'image_alt' => 'A silver aircraft wing stretching into a blue sky above the clouds',
                'is_featured' => true,
                'content' => "Aerospace has always begun with a question: what could come next? For an engineering community, that question becomes more useful when we ask it together.\n\nThis journal is a space to explore the people, ideas, and disciplines behind flight. It brings the technical and the personal into the same conversation, from the first design sketch to the lessons learned on a workshop floor.\n\n## A place for shared knowledge\n\nAn article can introduce a new idea, make a difficult concept easier to understand, or record a lesson that another engineer may need. Sharing knowledge gives experience a life beyond a single project.\n\nWe want to make room for thoughtful engineering explainers, reflections on learning, and perspectives from across the aerospace community. Clear writing and careful attribution matter as much as an interesting topic.\n\n## Looking ahead, together\n\nThe next generation of aerospace engineers needs opportunities to ask questions and encounter different paths through the profession. A conversation between students, practitioners, and researchers can make those paths easier to see.\n\nThis is an illustrative article for the SAEP website preview. It does not announce an official initiative or represent an adopted society position.",
            ],
            [
                'title' => 'The engineering behind a quieter, more efficient flight',
                'excerpt' => 'A closer look at the design questions connecting propulsion, performance, and the passenger experience.',
                'category' => 'engineering',
                'image' => 'images/propulsion.jpg',
                'image_alt' => 'An aircraft turbofan engine on a maintenance stand inside a hangar',
                'content' => "A good engineering question rarely has just one objective. An aircraft propulsion system must be considered alongside the airframe, operating conditions, maintenance needs, and the people around it.\n\n## Start with the whole system\n\nWhen we discuss efficiency, it helps to state the boundary of the problem. Are we considering the engine alone, the complete aircraft, or an entire mission? Each boundary changes which assumptions belong in the analysis.\n\nSound, weight, reliability, and performance are connected design concerns. Understanding a trade-off begins with a clear statement of what is being compared and how the result will be measured.\n\n## Questions worth asking\n\nWhat operating condition matters most? Which assumptions are supported by data? What information is still missing? These questions help turn an appealing concept into a useful technical discussion.\n\nThis sample article demonstrates the journal's engineering format. A published technical feature should include sources, review, and supporting evidence.",
            ],
            [
                'title' => 'A different perspective: thinking beyond the atmosphere',
                'excerpt' => 'What looking at Earth from orbit can teach us about the questions we choose to solve.',
                'category' => 'research',
                'image' => 'images/earth-from-orbit.jpg',
                'image_alt' => 'The curved horizon of Earth seen from orbit',
                'content' => "A change in perspective can change the problem we see. Space engineering invites us to consider connections between instruments, missions, data, and the people who use the results.\n\n## Begin with a useful question\n\nA research idea becomes stronger when its purpose is clear. Who needs the result? What decision could it inform? Which measurements would make it useful?\n\nThese questions can guide a student project just as readily as a larger research proposal. They help keep curiosity connected to a practical need without limiting the possibilities of discovery.\n\n## Make the process visible\n\nA good research story explains the method as well as the outcome. Discussing limitations and unanswered questions gives readers a way to engage with the work.\n\nThis is a sample research feature for the website preview, not a report of an actual SAEP research project.",
            ],
            [
                'title' => 'From the classroom to the flight line: finding your direction',
                'excerpt' => 'The questions, habits, and small steps that can help an aspiring aerospace engineer find a path.',
                'category' => 'careers',
                'image' => 'images/above-the-clouds.jpg',
                'image_alt' => 'An aircraft wing above a wide cloud layer',
                'content' => "A career rarely follows the neat line shown on a course outline. It develops through projects, conversations, practical experience, and a clearer understanding of what you enjoy doing.\n\n## Keep a record of your learning\n\nA short project reflection can be more useful than a long list of software names. Explain the problem, your contribution, the choices you made, and what you would change next time.\n\n## Ask specific questions\n\nWhen speaking with a practitioner, ask what a typical problem looks like, which habits help their work, and what they wish they had understood earlier. Specific questions invite useful answers.\n\nThis illustrative career article is general guidance for the website preview. It does not advertise a vacancy, certification, or guaranteed career outcome.",
            ],
            [
                'title' => 'Good engineering begins with a better conversation',
                'excerpt' => 'Why the stories between milestones deserve a place in our professional community.',
                'category' => 'member-stories',
                'image' => 'images/propulsion.jpg',
                'image_alt' => 'Detailed aircraft engine components in a workshop',
                'content' => "The most useful professional stories are not always about the biggest achievement. Sometimes they are about an unexpected result, a helpful mentor, or the moment a difficult concept finally made sense.\n\n## Share the lesson, not only the milestone\n\nA thoughtful reflection explains enough context for someone else to learn from it. What made the problem difficult? What changed your understanding? What would you tell someone starting the same task?\n\n## Leave room for other perspectives\n\nAn engineering community benefits from different experiences. Listening carefully makes it easier to understand both a technical challenge and the people working through it.\n\nThis sample story describes the kind of contribution the journal could feature. It is not attributed to an actual member or an actual event.",
            ],
            [
                'title' => 'Reading a research paper without losing the bigger picture',
                'excerpt' => 'A practical approach to understanding the question, method, and limits behind a technical paper.',
                'category' => 'research',
                'image' => 'images/earth-from-orbit.jpg',
                'image_alt' => 'Earth and its atmosphere against the darkness of space',
                'content' => "A technical paper is easier to approach when you know what you are looking for. Begin with the research question and the conclusion, then work back through the method and evidence.\n\n## Separate the claim from the evidence\n\nWrite the main claim in your own words. Then identify which figures, measurements, or arguments support it. Pay attention to assumptions and the conditions under which the result applies.\n\n## Keep a useful set of notes\n\nA few lines covering the question, method, result, and limitations can be enough to help you return to the paper later. Record the full citation so that your notes remain traceable.\n\nThis is an illustrative learning article prepared for the website preview.",
            ],
            [
                'title' => 'The value of asking “what did we learn?”',
                'excerpt' => 'Building a culture where project reflections become useful knowledge for the next team.',
                'category' => 'engineering',
                'image' => 'images/propulsion.jpg',
                'image_alt' => 'The fan blades and surrounding components of an aircraft engine',
                'content' => "A completed project leaves more than a final deliverable. It also leaves decisions, surprises, and practical knowledge that may be useful to the next team.\n\n## Make reflection a repeatable habit\n\nRecord what was expected, what actually happened, and what you would try next. A clear description is more valuable than a polished story that leaves out uncertainty.\n\n## Write for the next reader\n\nInclude enough context for someone outside the original project to understand the lesson. Protect confidential information and avoid presenting a personal observation as a universal rule.\n\nThis is sample editorial content for the SAEP website preview.",
            ],
        ];

        foreach ($stories as $index => $story) {
            Article::firstOrCreate(['slug' => Str::slug($story['title'])], [
                ...$story,
                'author_name' => 'SAEP Journal · Sample editorial',
                'published_at' => now()->subDays($index + 1)->startOfDay(),
                'is_demo' => true,
            ]);
        }
    }
}
