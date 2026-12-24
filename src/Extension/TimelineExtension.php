<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of ChatbotExtensions for BASE3 Framework.
 *
 * ChatbotExtensions provides optional response renderers for BASE3.
 * It extends the modular Chatbot client with additional output formats.
 * The extensions reuse existing Chatbot and runtime service contracts.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/chatbotextensions
 * https://github.com/ddbase3/ChatbotExtensions
 **********************************************************************/

namespace Base3\ChatbotExtensions\Extension;

final class TimelineExtension extends AbstractStructuredContentExtension {

	public static function getName(): string {
		return 'timelineextension';
	}

	public function id(): string {
		return 'timeline';
	}

	public function getLabel(): string {
		return 'Timeline';
	}

	public function getDescription(): string {
		return 'Renders chronological milestones, project phases, and process steps.';
	}

	public function getPriority(): int {
		return 140;
	}

	public function getExamplePrompts(): array {
		return ['Turn the project phases discovery, prototype, pilot, and rollout into a concise timeline.'];
	}

	protected function getStructuredSystemPrompt(array $context): string {
		return <<<'PROMPT'
An active timeline renderer is available in the chat. Users describe the desired presentation in natural language and are not expected to know its technical syntax.
If the user asks for a timeline, chronology, roadmap, milestone sequence, project phases, or any equivalent chronological presentation, you MUST use the renderer. Never return the payload as bare JSON and never place it in a generic `json` code block.
The complete output must use the exact fenced block identifier `base3-timeline`:
```base3-timeline
{"items":[{"date":"Q1 2026","title":"Prototype","text":"Build and validate the first working version.\n\n- Internal pilot\n- Feedback round","status":"completed"}]}
```
The opening fence, the exact identifier `base3-timeline`, the JSON object, and the closing fence are all mandatory.
`items` must contain between 1 and 12 entries. `title` is required plain text. `date` and `status` are optional plain text. `text` is optional Markdown for the milestone description. Allowed status values are `completed`, `current`, `planned`, and `neutral`.
Use Markdown inside `text` for paragraphs, emphasis, links, inline code, ordered lists, and unordered lists. Encode line breaks inside the JSON string with `\n`.
Preserve the intended order in the JSON array. Do not include HTML or fenced `base3-*` extension blocks inside `text`. Do not add properties other than `date`, `title`, `text`, and `status`.
When the user explicitly requests a timeline or roadmap, do not replace it with an ordinary list.
PROMPT;
	}

	protected function getBlockIdentifier(): string {
		return 'base3-timeline';
	}

	protected function getClientExportName(): string {
		return 'TimelinePlugin';
	}
}
