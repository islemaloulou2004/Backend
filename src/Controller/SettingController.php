<?php

namespace App\Controller;

use App\Entity\Setting;
use App\Repository\SettingRepository;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/settings')]
class SettingController extends AbstractController
{
    // =====================================
    // GET SETTINGS
    // =====================================

    #[Route('', methods: ['GET'])]
    public function index(
        SettingRepository $repo
    ): JsonResponse {

        $setting = $repo->findOneBy([]);

        if (!$setting) {

            return $this->json([]);
        }

        return $this->json([

            'id' => $setting->getId(),

            'site_title' =>
                $setting->getSiteTitle(),

            'site_url' =>
                $setting->getSiteUrl(),

            'default_timezone' =>
                $setting->getDefaultTimezone(),

            'light_logo' =>
                $setting->getLightLogo(),

            'dark_logo' =>
                $setting->getDarkLogo(),

            'favicon' =>
                $setting->getFavicon(),

            'mail_host' =>
                $setting->getMailHost(),

            'mail_port' =>
                $setting->getMailPort(),

            'mail_username' =>
                $setting->getMailUsername(),

            'mail_password' =>
                $setting->getMailPassword(),
        ]);
    }

    // =====================================
    // SAVE SETTINGS
    // =====================================

    #[Route('', methods: ['POST'])]
    public function save(
        Request $request,
        SettingRepository $repo,
        EntityManagerInterface $em
    ): JsonResponse {

        $setting = $repo->findOneBy([]);

        if (!$setting) {

            $setting = new Setting();
        }

        // =====================================
        // TEXT
        // =====================================

        $setting->setSiteTitle(
            $request->request->get('site_title')
        );

        $setting->setSiteUrl(
            $request->request->get('site_url')
        );

        $setting->setDefaultTimezone(
            $request->request->get('default_timezone')
        );

        $setting->setMailHost(
            $request->request->get('mail_host')
        );

        $setting->setMailPort(
            (int) $request->request->get('mail_port')
        );

        $setting->setMailUsername(
            $request->request->get('mail_username')
        );

        $setting->setMailPassword(
            $request->request->get('mail_password')
        );

        // =====================================
        // UPLOADS
        // =====================================

        $uploadDir =
            $this->getParameter('kernel.project_dir')
            . '/public/uploads/settings/';

        if (!file_exists($uploadDir)) {

            mkdir($uploadDir, 0777, true);
        }

        // LIGHT LOGO

        $lightLogo =
            $request->files->get('light_logo');

        if ($lightLogo) {

            $fileName =
                uniqid() . '.' .
                $lightLogo->guessExtension();

            $lightLogo->move(
                $uploadDir,
                $fileName
            );

            $setting->setLightLogo($fileName);
        }

        // DARK LOGO

        $darkLogo =
            $request->files->get('dark_logo');

        if ($darkLogo) {

            $fileName =
                uniqid() . '.' .
                $darkLogo->guessExtension();

            $darkLogo->move(
                $uploadDir,
                $fileName
            );

            $setting->setDarkLogo($fileName);
        }

        // FAVICON

        $favicon =
            $request->files->get('favicon');

        if ($favicon) {

            $fileName =
                uniqid() . '.' .
                $favicon->guessExtension();

            $favicon->move(
                $uploadDir,
                $fileName
            );

            $setting->setFavicon($fileName);
        }

        // SAVE

        $em->persist($setting);

        $em->flush();

        return $this->json([

            'message' =>
                'Settings saved successfully'
        ]);
    }
}