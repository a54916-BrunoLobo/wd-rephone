<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Catalogo';

$this->registerCssFile('@web/css/catalogo.css');
?>

    <div class="container-fluid py-4">
        <div class="row">

            <aside class="col-lg-3 col-md-4 mb-4 overflow-auto">
                <div class="filters bg-light p-3 rounded shadow-sm">
                    <h5>Filtros</h5>
                    <div class="accordion" id="filtersAccordion">
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingPrice">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrice">
                                    Preços
                                </button>
                            </h6>
                            <div id="collapsePrice" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <div class="price-range-container">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>100€</span>
                                            <span>1000€</span>
                                        </div>
                                        <input type="range" class="form-range" min="100" max="1000" step="10" id="priceRange">
                                        <div class="text-center mt-2">
                                            <span id="priceOutput">500€</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingStorage">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseStorage">
                                    Armazenamento
                                </button>
                            </h6>
                            <div id="collapseStorage" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form class="storage-options">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="storage64" value="64GB">
                                            <label class="form-check-label" for="storage64">64GB</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="storage128" value="128GB">
                                            <label class="form-check-label" for="storage128">128GB</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="storage256" value="256GB">
                                            <label class="form-check-label" for="storage256">256GB</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="storage512" value="512GB">
                                            <label class="form-check-label" for="storage512">512GB</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="storage1tb" value="1TB">
                                            <label class="form-check-label" for="storage1tb">1TB</label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingRam">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRam">
                                    Ram
                                </button>
                            </h6>
                            <div id="collapseRam" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form class="ram-options">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="ram4" value="4GB">
                                            <label class="form-check-label" for="ram4">4GB</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="ram8" value="8GB">
                                            <label class="form-check-label" for="ram8">8GB</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="ram16" value="16GB">
                                            <label class="form-check-label" for="ram16">12GB</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="ram32" value="32GB">
                                            <label class="form-check-label" for="ram32">16GB</label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingBateria">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBateria">
                                    Bateria
                                </button>
                            </h6>
                            <div id="collapseBateria" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form class="battery-options">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="batteryNovo" value="Novo">
                                            <label class="form-check-label" for="batteryNovo">Nova</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="batteryExcelente" value="Excelente">
                                            <label class="form-check-label" for="batteryExcelente">Excelente</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="batteryBom" value="Bom">
                                            <label class="form-check-label" for="batteryBom">Bom</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="batterySatisfatorio" value="Satisfatório">
                                            <label class="form-check-label" for="batterySatisfatorio">Satisfatório</label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingCor">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCor">
                                    Cor
                                </button>
                            </h6>
                            <div id="collapseCor" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form class="color-options">
                                        <div class="row g-3">

                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorRed">
                                                <label for="colorRed">Red</label>
                                            </div>
                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorBlue">
                                                <label for="colorBlue">Blue</label>
                                            </div>
                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorGreen">
                                                <label for="colorGreen">Green</label>
                                            </div>

                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorWhite">
                                                <label for="colorWhite">White</label>
                                            </div>
                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorBlack">
                                                <label for="colorBlack">Black</label>
                                            </div>
                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorGrey">
                                                <label for="colorGrey">Grey</label>
                                            </div>

                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorPurple">
                                                <label for="colorPurple">Purple</label>
                                            </div>
                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorYellow">
                                                <label for="colorYellow">Yellow</label>
                                            </div>
                                            <div class="col-4 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" id="colorPink">
                                                <label for="colorPink">Pink</label>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingCâmera">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCâmera">
                                    Câmera
                                </button>
                            </h6>
                            <div id="collapseCâmera" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form class="camera-options">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="camera12MP" value="12MP">
                                            <label class="form-check-label" for="camera12MP">12MP</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="camera48MP" value="48MP">
                                            <label class="form-check-label" for="camera48MP">48MP</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="camera50MP" value="50MP">
                                            <label class="form-check-label" for="camera50MP">50MP</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="camera108MP" value="108MP">
                                            <label class="form-check-label" for="camera108MP">108MP</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="camera200MP" value="200MP">
                                            <label class="form-check-label" for="camera200MP">200MP</label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="headingEstado">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEstado">
                                    Estado
                                </button>
                            </h6>
                            <div id="collapseEstado" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form class="Estado-options">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="EstadoNovo" value="Novo">
                                            <label class="form-check-label" for="EstadoNovo">Novo</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="EstadoExcelente" value="Excelente">
                                            <label class="form-check-label" for="EstadoExcelente">Excelente</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="EstadoBom" value="Bom">
                                            <label class="form-check-label" for="EstadoBom">Bom</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input custom-checkbox" type="checkbox" id="EstadoSatisfatorio" value="Satisfatório">
                                            <label class="form-check-label" for="EstadoSatisfatorio">Satisfatório</label>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>


            <section class="col-lg-9 col-md-8">
                <div class="row mb-4">
                    <div class="col-12">
                        <input type="search" class="form-control" placeholder="Pesquisar por telemóveis...">
                    </div>
                </div>

                <div class="row g-3">

                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                                <span class="badge bg-danger text-white position-absolute top-0 start-0 m-2">-30% off</span>
                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="text-danger fw-bold">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                                <span class="badge bg-danger text-white position-absolute top-0 start-0 m-2">-30% off</span>
                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="text-danger fw-bold">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                                <span class="badge bg-danger text-white position-absolute top-0 start-0 m-2">-30% off</span>
                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="text-danger fw-bold">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                                <span class="badge bg-danger text-white position-absolute top-0 start-0 m-2">-30% off</span>
                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="text-danger fw-bold">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="fw-bold" style="color: black">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="fw-bold" style="color: black">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="fw-bold" style="color: black">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="fw-bold" style="color: black">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="fw-bold" style="color: black">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card h-100 shadow-sm">

                            <div class="position-relative">
                                <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">

                            </div>

                            <div class="card-body text-center">
                                <p class="card-title small fw-semibold mb-2">
                                    Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                </p>
                                <h5 class="fw-bold" style="color: black">139,99€</h5>
                                <p class="text-muted small mb-2">
                                    Vendido por RePhone<br>
                                    <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                </p>
                            </div>

                            <div class="card-footer text-center bg-white">
                                <button class="btn btn-outline-secondary btn-sm me-3">
                                    <i class="bi bi-cart"></i> Adicionar
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left-right"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const priceRange = document.getElementById('priceRange');
                    const priceOutput = document.getElementById('priceOutput');

                    priceRange.addEventListener('input', function() {
                        priceOutput.textContent = `${priceRange.value}€`;
                    });
                });
            </script>
        </div>
    </div>


   