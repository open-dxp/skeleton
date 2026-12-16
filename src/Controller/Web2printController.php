<?php

declare(strict_types=1);

/**
 * OpenDXP
 *
 * This source file is licensed under the GNU General Public License version 3 (GPLv3).
 *
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 * @copyright  Copyright (c) Pimcore GmbH (https://pimcore.com)
 * @copyright  Modification Copyright (c) OpenDXP (https://www.opendxp.ch)
 * @license    https://www.gnu.org/licenses/gpl-3.0.html  GNU General Public License version 3 (GPLv3)
 */

namespace App\Controller;

use Exception;
use OpenDxp\Controller\FrontendController;
use OpenDxp\Model\Document\Hardlink;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Web2printController extends FrontendController
{
    public function defaultAction(Request $request): Response
    {
        $template = $this->document->getProperty('hide-layout') === true
            ? 'web2print/default_no_layout.html.twig'
            : 'web2print/default.html.twig';

        return $this->render($template, [
            'printermarks' => $request->attributes->getBoolean('printermarks'),
        ]);
    }

    /**
     * @throws Exception
     */
    public function containerAction(Request $request): Response
    {
        $children = [];
        foreach ($this->document->getAllChildren() as $child) {
            if ($child instanceof Hardlink) {
                $child = Hardlink\Service::wrap($child);
            }

            $child->setProperty('hide-layout', 'bool', true, false, true);
            $children[] = $child;
        }

        return $this->render('web2print/container.html.twig', [
            'printermarks' => $request->attributes->getBoolean('printermarks'),
            'allChildren'  => $children,
        ]);
    }
}
