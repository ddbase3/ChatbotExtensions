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

use Base3\AssistantFoundation\Dto\AssistantResponseClientPlugin;

abstract class AbstractStructuredContentExtension extends AbstractChatbotExtension {

	abstract protected function getBlockIdentifier(): string;

	abstract protected function getClientExportName(): string;

	abstract protected function getStructuredSystemPrompt(array $context): string;

	public function getRequirements(): array {
		return ['ClientStack Markdown renderer'];
	}

	final public function getSystemPrompt(array $context): string {
		if (array_key_exists('use_markdown', $context) && empty($context['use_markdown'])) {
			return sprintf(
				'Structured rendering is unavailable because Markdown rendering is disabled. Do not emit %s blocks.',
				$this->getBlockIdentifier()
			);
		}

		return $this->getStructuredSystemPrompt($context);
	}

	public function getClientPlugin(array $context): ?AssistantResponseClientPlugin {
		return new AssistantResponseClientPlugin(
			$this->id(),
			$this->resolveVersionedAsset('plugin/ChatbotExtensions/assets/chatbot/StructuredContentPlugins.js'),
			$this->getClientExportName(),
			['strings' => $this->getClientStrings($context)]
		);
	}
}
