<?php
/**
 * DokuWiki Plugin flowcharts (Action Component)
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  Jakob Schwichtenberg <mail@jakobschwichtenberg.com>
 */

// must be run within Dokuwiki
if (!defined('DOKU_INC')) {
    die();
}

class action_plugin_flowcharts extends DokuWiki_Action_Plugin
{
    public function register(Doku_Event_Handler $controller) {
        $controller->register_hook('TPL_METAHEADER_OUTPUT', 'BEFORE', $this,
                                   '_loadmermaid');
    }

    public function _loadmermaid(Doku_Event $event, $param) {
        $event->data['script'][] = array(
            'type'    => 'text/javascript',
            'charset' => 'utf-8',
            '_data'   => '',
            'src'     => DOKU_BASE . "lib/plugins/flowcharts/mermaid.min.js"
        );

        $event->data['script'][] = array(
            'type'    => 'text/javascript',
            'charset' => 'utf-8',
            '_data'   => '
                mermaid.initialize({
                    securityLevel: "loose",
                    flowchart: { htmlLabels: true }
                });

                // Set up an event listener so that it runs after rendering is complete.
                window.addEventListener("load", function() {
                    // To account for the rendering of the Mermaid (which is asynchronous),
                    // apply the attributes after a slight delay.
                    setTimeout(function() {
                        var mermaidLinks = document.querySelectorAll(".mermaid a, .mermaid .clickable");
                        mermaidLinks.forEach(function(link) {
                            link.setAttribute("target", "_blank");
                            link.setAttribute("rel", "noopener noreferrer");
                        });
                    }, 1500); // Waiting 1.5 seconds (to account for slow rendering)
                });
            '
        );

        $event->data['link'][] = array (
            'rel'     => 'stylesheet',
            'type'    => 'text/css',
            'href'    => DOKU_BASE . "lib/plugins/flowcharts/mermaid-override.css",
        );
    }
}
