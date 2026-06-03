<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Bundle\CoreBundle\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\HttpFoundation\File\UploadedFile;

abstract class ImageType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', TextType::class, [
                'label' => 'sylius.form.image.type',
                'required' => false,
            ])
            ->add('file', FileType::class, [
                'label' => 'sylius.form.image.file',
            ])
            ->add('cachedFilePath', HiddenType::class, [
                'mapped' => false,
                'required' => false,
            ])
            ->add('cachedFileName', HiddenType::class, [
                'mapped' => false,
                'required' => false,
            ])
            ->add('cachedFileData', HiddenType::class, [
                'mapped' => false,
                'required' => false,
            ])
        ;

        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
            $data = $event->getData();

            if (isset($data['file']) && $data['file'] instanceof UploadedFile) {
                $uploadedFile = $data['file'];
                $tempDir = sys_get_temp_dir() . '/sylius_cached_uploads';

                if (!is_dir($tempDir)) {
                    mkdir($tempDir, 0777, true);
                }

                $cachedFileName = uniqid('cached_', true) . '_' . $uploadedFile->getClientOriginalName();
                $cachedFilePath = $tempDir . '/' . $cachedFileName;

                copy($uploadedFile->getPathname(), $cachedFilePath);
                $fileContent = file_get_contents($cachedFilePath);
                $fileData = $fileContent !== false ? base64_encode($fileContent) : '';

                $data['cachedFilePath'] = $cachedFileName;
                $data['cachedFileName'] = $uploadedFile->getClientOriginalName();
                $data['cachedFileData'] = $fileData;

                $event->setData($data);
            } elseif (
                empty($data['file']) &&
                !empty($data['cachedFilePath']) &&
                !empty($data['cachedFileName']) &&
                !empty($data['cachedFileData'])
            ) {
                $tempDir = sys_get_temp_dir() . '/sylius_cached_uploads';
                $cachedFilePath = $tempDir . '/' . basename($data['cachedFilePath']);

                if (!file_exists($cachedFilePath)) {
                    $fileContent = base64_decode($data['cachedFileData'], true);
                    if ($fileContent !== false && !empty($fileContent)) {
                        if (!is_dir($tempDir)) {
                            mkdir($tempDir, 0777, true);
                        }
                        file_put_contents($cachedFilePath, $fileContent);
                    }
                }

                if (file_exists($cachedFilePath)) {
                    $uploadedFile = new UploadedFile(
                        $cachedFilePath,
                        $data['cachedFileName'],
                        null,
                        null,
                        true,
                    );
                    $data['file'] = $uploadedFile;
                    $event->setData($data);
                }
            }
        });
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_image';
    }
}
