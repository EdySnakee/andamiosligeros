<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DetalleProductoGaleria extends Model
{
    protected $table = 'detalle_producto_galeria';
    public $timestamps = false;
    protected $primaryKey = 'id_imagen';

    protected $fillable = [
        'id_producto',
        'archivo',
        'alt',
        'orden',
        'created_at',
    ];

    /**
     * Construye el listado ordenado de imágenes para las fichas técnicas web.
     * Prioridad: imagen principal -> galería propia -> respaldo de tienda en línea (file_tipo = 'galeria').
     *
     * @param  array $productos Filas de productos + detalle_producto indexadas por id_producto
     * @return array<int, array<int, array{url: string, alt: string}>>
     */
    public static function imagenesParaFichas(array $productos)
    {
        if (empty($productos)) {
            return [];
        }

        $idsProductos = [];
        foreach ($productos as $idProd => $prod) {
            $idsProductos[] = (int) $idProd;
        }

        $galeriasPropias = [];
        try {
            $rowsGaleria = self::whereIn('id_producto', $idsProductos)
                ->orderBy('orden', 'ASC')
                ->orderBy('id_imagen', 'ASC')
                ->get();

            foreach ($rowsGaleria as $row) {
                $galeriasPropias[(int) $row->id_producto][] = $row;
            }
        } catch (\Exception $e) {
            $galeriasPropias = [];
        }

        $idsWebRespaldo = [];
        foreach ($productos as $idProd => $prod) {
            $pid = (int) $idProd;
            if (empty($galeriasPropias[$pid]) && !empty($prod->id_product_web) && (int) $prod->id_product_web > 0) {
                $idsWebRespaldo[] = (int) $prod->id_product_web;
            }
        }
        $idsWebRespaldo = array_values(array_unique($idsWebRespaldo));

        $galeriasTienda = [];
        if (!empty($idsWebRespaldo)) {
            $rowsTienda = ItemFiles::whereIn('id_product', $idsWebRespaldo)
                ->where('file_tipo', 'galeria')
                ->orderBy('orden', 'ASC')
                ->orderBy('id_file', 'ASC')
                ->get();

            foreach ($rowsTienda as $row) {
                $galeriasTienda[(int) $row->id_product][] = $row;
            }
        }

        $resultado = [];
        foreach ($productos as $idProd => $prod) {
            $pid = (int) $idProd;
            $altBase = !empty($prod->nombre_p) ? trim($prod->nombre_p) : '';
            $imagenes = [];
            $urlsVistas = [];

            $agregar = function ($url, $alt) use (&$imagenes, &$urlsVistas, $altBase) {
                $url = trim((string) $url);
                if ($url === '' || isset($urlsVistas[$url])) {
                    return;
                }
                $urlsVistas[$url] = true;
                $imagenes[] = [
                    'url' => $url,
                    'alt' => trim((string) $alt) !== '' ? trim((string) $alt) : $altBase,
                ];
            };

            if (!empty($prod->imagen)) {
                $agregar(url('storage/productos/' . $pid . '/' . $prod->imagen), $altBase);
            }

            if (!empty($galeriasPropias[$pid])) {
                foreach ($galeriasPropias[$pid] as $item) {
                    if (!empty($item->archivo)) {
                        $agregar(
                            url('storage/productos/' . $pid . '/galeria/' . $item->archivo),
                            $item->alt
                        );
                    }
                }
            } elseif (!empty($prod->id_product_web) && !empty($galeriasTienda[(int) $prod->id_product_web])) {
                foreach ($galeriasTienda[(int) $prod->id_product_web] as $item) {
                    if (!empty($item->file_url)) {
                        $agregar($item->file_url, $item->file_alt);
                    }
                }
            }

            $resultado[$pid] = $imagenes;
        }

        return $resultado;
    }
}
